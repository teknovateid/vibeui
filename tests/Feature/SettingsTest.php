<?php

use App\Livewire\Settings\DeleteUser;
use App\Livewire\Settings\LoginHistory;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(DatabaseTransactions::class);

beforeEach(function () {
    $this->user = User::factory()->create([
        'name' => 'John Doe',
        'email' => 'john.' . uniqid() . '@example.com',
        'username' => 'johndoe_' . uniqid(),
        'phone' => '0812' . rand(10000000, 99999999),
        'password' => Hash::make('password123'),
    ]);
});

test('guests are redirected from settings to login', function () {
    $this->get(route('docs.settings.account'))
        ->assertRedirect(route('login'));
});

test('authenticated user can view settings account page', function () {
    $this->actingAs($this->user)
        ->get(route('docs.settings.account'))
        ->assertOk()
        ->assertSeeLivewire(Profile::class)
        ->assertSee('xl:grid-cols-12', false)
        ->assertSee('vibe-filepond-avatar', false)
        ->assertSee(__('vibe/settings.profile.account_detail_title'))
        ->assertSee(__('vibe/settings.profile.interface_language'))
        ->assertDontSee('name="position"', false);
});

test('authenticated user can view appearance page with sidebar, header, and custom primary color controls', function () {
    $this->actingAs($this->user)
        ->get(route('docs.settings.appearance'))
        ->assertOk()
        ->assertSee('Custom primary color')
        ->assertDontSee('Brand color')
        ->assertSee('Desktop sidebar')
        ->assertSee('Application header')
        ->assertSee('sidebarCustomBg')
        ->assertSee('sidebarCustomFg')
        ->assertSee('headerCustomBg')
        ->assertSee('headerCustomFg')
        ->assertSee('tableCustomHeaderBg')
        ->assertSee('tableCustomHeaderFg')
        ->assertSee('tableCustomBorder');
});

test('appearance page exposes foreground token controls and auto-contrast helpers across theme layers', function () {
    $this->actingAs($this->user)
        ->get(route('docs.settings.appearance'))
        ->assertOk()
        ->assertSee('primaryCustomFg', false)
        ->assertSee('surfaceCustomFg', false)
        ->assertSee('surfaceCustomCardFg', false)
        ->assertSee('surfaceCustomSecondaryFg', false)
        ->assertSee('surfaceCustomMutedFg', false)
        ->assertSee('surfaceCustomPopoverFg', false)
        ->assertSee('surfaceCustomContainerFg', false)
        ->assertSee('navCustomHoverBg', false)
        ->assertSee('navCustomHoverFg', false)
        ->assertSee('semanticCustomWarningFg', false)
        ->assertSee('autoAdjustSurfaceForegrounds()', false)
        ->assertSee('autoAdjustSidebarFg()', false)
        ->assertSee('autoAdjustHeaderFg()', false)
        ->assertSee('autoAdjustTableFg()', false)
        ->assertSee('autoAdjustSemanticFg()', false)
        ->assertDontSee("color: '#ffffff'", false);
});

test('profile component updates user details in database', function () {
    Livewire::actingAs($this->user)
        ->test(Profile::class)
        ->assertSet('name', 'John Doe')
        ->assertSet('email', $this->user->email)
        ->set('name', 'John Updated')
        ->set('username', 'john_updated_' . uniqid())
        ->set('phone', '081399998888')
        ->call('updateProfile')
        ->assertHasNoErrors()
        ->assertDispatched('toast');

    $this->user->refresh();

    expect($this->user->name)->toBe('John Updated')
        ->and($this->user->phone)->toBe('081399998888');
});

test('profile component uploads and removes user avatar on public disk', function () {
    Config::set('filesystems.default', 'public');
    Config::set('livewire.temporary_file_upload.disk', 'public');
    Storage::fake('public');

    $file = UploadedFile::fake()->image('avatar.png', 200, 200);

    Livewire::actingAs($this->user)
        ->test(Profile::class)
        ->set('avatar_file', $file)
        ->assertHasNoErrors()
        ->assertDispatched('profile-avatar-saved')
        ->assertDispatched('toast');

    $this->user->refresh();

    expect($this->user->avatar)->not->toBeNull();
    Storage::disk('public')->assertExists($this->user->avatar);

    $storedAvatar = $this->user->avatar;

    Livewire::actingAs($this->user)
        ->test(Profile::class)
        ->call('removeAvatar')
        ->assertHasNoErrors()
        ->assertSet('avatar', null)
        ->assertSet('avatarUrl', null)
        ->assertDispatched('profile-avatar-removed')
        ->assertDispatched('toast');

    $this->user->refresh();

    expect($this->user->avatar)->toBeNull();
    Storage::disk('public')->assertMissing($storedAvatar);
});

test('profile component resends email verification notification with rate limiting', function () {
    Notification::fake();

    $unverifiedUser = User::factory()->unverified()->create();
    RateLimiter::clear('verify-email-profile|' . $unverifiedUser->id);

    Livewire::actingAs($unverifiedUser)
        ->test(Profile::class)
        ->assertSet('emailVerified', false)
        ->call('resendEmailVerification')
        ->assertDispatched('toast');

    Notification::assertSentTo($unverifiedUser, VerifyEmail::class);
});

test('password component validates password confirmation correctly', function () {
    session(['auth.password_confirmed_at' => time()]);

    Livewire::actingAs($this->user)
        ->test(Password::class)
        ->set('password', 'newpassword123')
        ->set('password_confirmation', 'differentpassword')
        ->call('updatePassword')
        ->assertHasErrors(['password']);

    // Password should NOT have changed
    $this->user->refresh();
    expect(Hash::check('password123', $this->user->password))->toBeTrue();
});

test('password component updates password in database when valid', function () {
    session(['auth.password_confirmed_at' => time()]);

    Livewire::actingAs($this->user)
        ->test(Password::class)
        ->set('password', 'newpassword123')
        ->set('password_confirmation', 'newpassword123')
        ->call('updatePassword')
        ->assertHasNoErrors()
        ->assertDispatched('toast');

    $this->user->refresh();
    expect(Hash::check('newpassword123', $this->user->password))->toBeTrue();
});

test('login history component renders sessions and terminates a session with password', function () {
    $otherSessionId = 'other_device_session_' . uniqid();
    DB::table('sessions')->insert([
        'id' => $otherSessionId,
        'user_id' => $this->user->id,
        'ip_address' => '10.0.0.1',
        'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15',
        'payload' => 'dummy_payload',
        'last_activity' => time() - 3600,
    ]);

    Livewire::actingAs($this->user)
        ->test(LoginHistory::class)
        ->assertSee('iPhone')
        ->call('confirmLogout', 'single', $otherSessionId)
        ->assertSet('confirmingLogout', true)
        ->set('password', 'wrong-password')
        ->call('executeLogout')
        ->assertHasErrors(['password'])
        ->set('password', 'password123')
        ->call('executeLogout')
        ->assertDispatched('toast');

    $exists = DB::table('sessions')->where('id', $otherSessionId)->exists();
    expect($exists)->toBeFalse();
});

test('delete user component validates password and deletes user account', function () {
    Livewire::actingAs($this->user)
        ->test(DeleteUser::class)
        ->call('confirmUserDeletion')
        ->assertSet('confirmingDeletion', true)
        ->set('password', 'wrong-pass')
        ->call('deleteUser')
        ->assertHasErrors(['password']);

    expect(User::find($this->user->id))->not->toBeNull();

    Livewire::actingAs($this->user)
        ->test(DeleteUser::class)
        ->set('password', 'password123')
        ->call('deleteUser')
        ->assertRedirect('/');

    expect(User::find($this->user->id))->toBeNull();
});

test('security settings page omits sessions section and uses uniform column widths', function () {
    $response = $this->actingAs($this->user)
        ->withSession([
            'auth.password_confirmed_at' => time(),
            'auth.confirmed_route' => 'docs.settings.security',
        ])
        ->get(route('docs.settings.security'))
        ->assertOk()
        ->assertDontSeeLivewire(LoginHistory::class)
        ->assertDontSee(__('vibe/settings.security.sessions_title'))
        ->assertDontSee(__('vibe/settings.login_history.all_sessions'))
        ->assertSee('xl:grid-cols-12', false)
        ->assertSee('xl:col-span-4', false)
        ->assertSee('xl:col-span-8', false)
        ->assertDontSee('gap-x-20', false);

    $html = $response->getContent();
    expect(substr_count($html, 'xl:grid-cols-12'))->toBeGreaterThanOrEqual(4);
});

test('login history settings page exclusively renders sessions section with uniform column widths', function () {
    $this->actingAs($this->user)
        ->withSession([
            'auth.password_confirmed_at' => time(),
        ])
        ->get(route('docs.settings.login-history'))
        ->assertOk()
        ->assertSeeLivewire(LoginHistory::class)
        ->assertSee(__('vibe/settings.security.sessions_title'))
        ->assertSee(__('vibe/settings.login_history.all_sessions'))
        ->assertSee('xl:grid-cols-12', false)
        ->assertSee('xl:col-span-4', false)
        ->assertSee('xl:col-span-8', false)
        ->assertDontSee('gap-x-20', false);
});

test('appearance settings page uses uniform column widths', function () {
    $response = $this->actingAs($this->user)
        ->get(route('docs.settings.appearance'))
        ->assertOk()
        ->assertSee('xl:grid-cols-12', false)
        ->assertSee('xl:col-span-4', false)
        ->assertSee('xl:col-span-8', false)
        ->assertSee('md:min-h-155', false)
        ->assertSee('p-4 sm:p-6 space-y-8', false)
        ->assertSee('w-full md:w-60 shrink-0', false)
        ->assertSee('relative h-full flex items-start', false)
        ->assertDontSee('gap-x-20', false);

    $html = $response->getContent();
    expect(substr_count($html, 'xl:grid-cols-12'))->toBe(13);
});

test('appearance page organizes sections into accessible sub-tabs and segmented button groups with localized presets', function () {
    $response = $this->actingAs($this->user)
        ->get(route('docs.settings.appearance'))
        ->assertOk()
        ->assertSee('role="tablist"', false)
        ->assertSee('appearance-panel-theme', false)
        ->assertSee('appearance-panel-chrome', false)
        ->assertSee('appearance-panel-components', false)
        ->assertSee('appearance-panel-effects', false)
        ->assertSee('selectAppearanceTab(', false)
        ->assertSee('onAppearanceTabKeydown(', false)
        ->assertSee('semanticPresetsI18n', false)
        ->assertSee('chartPresetsI18n', false)
        ->assertSee('appearanceTabs', false)
        ->assertSee('vibe-button-group', false)
        ->assertSee('selectSidebarBorderMode(', false)
        ->assertSee('selectNavDensity(', false)
        ->assertSee('selectHeaderBorderMode(', false)
        ->assertSee('selectMotionFeel(', false)
        ->assertSee('togglePageMotion(', false)
        ->assertDontSee('0.01ms', false)
        ->assertDontSee('Smooth Transition Animation', false)
        ->assertDontSee('Animasi Transisi Halus', false)
        ->assertDontSee('&check;', false)
        ->assertDontSee('bg-primary/10 text-primary font-semibold ring-1 ring-primary', false);

    $html = $response->getContent();
    expect(substr_count($html, 'role="tabpanel"'))->toBe(4)
        ->and(substr_count($html, 'autoAdjustPrimaryFg()'))->toBe(0);

    foreach (['en', 'id'] as $locale) {
        app()->setLocale($locale);
        expect(__('vibe/settings.appearance.tabs.theme'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.tabs.chrome'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.tabs.components'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.tabs.effects'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.motion_feel_label'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.motion_page_label'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.motion_preset_label'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.motion_presets.fadeUp.name'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.theme_anim_title'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.theme_animations.curtain.name'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.read_only_banner_title'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.saving_badge'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.semantic_presets.vibrant'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.chart_presets.rainbow'))->toBeString()->not->toBeEmpty()
            ->and(__('vibe/settings.appearance.live_engine'))->toBeString()->not->toBeEmpty();
    }
});

test('all settings pages use sticky left text columns, sticky navigation tabs, overflow-clip card containers, and scaled-up typography', function () {
    $pages = [
        [
            'route' => 'docs.settings.appearance',
            'minRows' => 13,
            'stickyClass' => 'xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0',
        ],
        [
            'route' => 'docs.settings.account',
            'minRows' => 4,
            'stickyClass' => 'xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--docs-toc-top,5rem) xl:self-start min-w-0',
        ],
        [
            'route' => 'docs.settings.security',
            'minRows' => 4,
            'stickyClass' => 'xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--docs-toc-top,5rem) xl:self-start min-w-0',
        ],
        [
            'route' => 'docs.settings.login-history',
            'minRows' => 1,
            'stickyClass' => 'xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--docs-toc-top,5rem) xl:self-start min-w-0',
        ],
    ];

    foreach ($pages as $page) {
        $response = $this->actingAs($this->user)
            ->withSession([
                'auth.password_confirmed_at' => time(),
                'auth.confirmed_route' => 'docs.settings.security',
            ])
            ->get(route($page['route']))
            ->assertOk()
            ->assertSee('p-0 overflow-clip', false)
            ->assertDontSee('p-0 overflow-hidden', false)
            ->assertSee('md:sticky md:top-(--docs-toc-top,5rem)', false)
            ->assertSee('--docs-subtabs-top:', false)
            ->assertSee($page['stickyClass'], false)
            ->assertDontSee('font-semibold rounded-full border transition-colors text-[10px]', false);

        $html = $response->getContent();
        $rowCount = substr_count($html, 'xl:grid-cols-12');
        $stickyCount = substr_count($html, $page['stickyClass']);

        expect($rowCount)->toBeGreaterThanOrEqual($page['minRows'])
            ->and($stickyCount)->toBe($rowCount);
    }

    $appearanceResponse = $this->actingAs($this->user)
        ->get(route('docs.settings.appearance'))
        ->assertOk()
        ->assertSee('sticky top-(--docs-subtabs-top,0px) z-20 bg-card', false)
        ->assertSee('--settings-sticky-top: calc(var(--docs-subtabs-top, 0px) + 4.25rem);', false)
        ->assertSee('h-9 px-3.5 text-sm gap-2 rounded-lg', false)
        ->assertDontSee('saveGlobalSettings(false)', false)
        ->assertDontSee(__('vibe/settings.appearance.save_global_btn'))
        ->assertDontSee('max-w-2xl 2xl:max-w-3xl', false)
        ->assertDontSee('grid-cols-1 sm:grid-cols-2 gap-4 max-w-lg', false);

    $appearanceHtml = $appearanceResponse->getContent();
    expect(substr_count($appearanceHtml, 'resetToDefault()'))->toBe(1)
        ->and(substr_count($appearanceHtml, 'copyCssVariables()'))->toBe(1);

    $settingsViews = array_merge(
        glob(resource_path('views/docs/settings/*.blade.php')) ?: [],
        glob(resource_path('views/livewire/settings/*.blade.php')) ?: []
    );
    expect($settingsViews)->not->toBeEmpty();

    foreach ($settingsViews as $viewFile) {
        $content = file_get_contents($viewFile);
        expect(preg_match('/<vibe:(?:badge|button(?:\.(?:group|delete))?)\b[^>]*\bsize=/s', $content))
            ->toBe(0, "Found explicit size prop on badge/button in {$viewFile}");
    }
});
