<?php

use App\Http\Controllers\DashboardPageController;
use App\Http\Controllers\EditableController;
use App\Http\Controllers\FilepondController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SelectController;
use App\Http\Middleware\EnsureDemoUserIsLoggedIn;
use App\Models\SalesMetric;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

if (app()->environment('local', 'testing')) {
    Route::post('/dev-login-demo', function () {
        $user = User::firstOrCreate(
            ['email' => 'demo@vibeui.test'],
            [
                'name' => 'Demo User',
                'username' => 'demouser',
                'phone' => '08123456789',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        Auth::login($user);

        return redirect()->back();
    })->name('dev.login.demo');
}

Route::prefix('docs/blade')->name('docs.')->group(function () {
    Route::view('/', 'docs.index')->name('index');
    Route::view('/instalation', 'docs.instalation.index')->name('instalation.index');
    Route::view('/appearance', 'docs.appearance.index')->name('appearance.index');
    Route::view('/design-system', 'docs.design-system.index')->name('design-system.index');
    Route::view('/typography', 'docs.typography.index')->name('typography.index');
    Route::view('/directories', 'docs.directories.index')->name('directories.index');
    Route::view('/layouts', 'docs.layouts.index')->name('layouts.index');
    Route::view('/pages', 'docs.pages.index')->name('pages.index');
    Route::view('/mcp', 'docs.mcp.index')->name('mcp.index');
    Route::view('/shortcut', 'docs.shortcut.index')->name('shortcut.index');
    Route::view('/sound', 'docs.sound.index')->name('sound.index');
    Route::view('/motion', 'docs.motion.index')->name('motion.index');
    Route::get('/layouts/demo/{style?}', function (?string $style = 'sidebar') {
        $allowed = \App\Support\LayoutDocsCatalog::slugs();
        $resolvedStyle = in_array($style, $allowed, true) ? $style : ($allowed[0] ?? 'sidebar');

        if (request()->boolean('embed') && app()->bound('debugbar')) {
            app('debugbar')->disable();
        }

        return view('docs.layouts.demo', ['style' => $resolvedStyle]);
    })->name('layouts.demo');

    Route::prefix('auth')->name('auth.')->group(function () {
        Route::view('/', 'docs.auth.index')->name('index');
        Route::view('/installation', 'docs.auth.installation')->name('installation');
        Route::get('/confirm', function () {
            if (! Auth::check() && app()->environment('local', 'testing')) {
                $user = User::firstOrCreate(
                    ['email' => 'demo@vibeui.test'],
                    [
                        'name' => 'Demo User',
                        'username' => 'demouser',
                        'phone' => '08123456789',
                        'password' => bcrypt('password'),
                        'email_verified_at' => now(),
                    ]
                );
                Auth::login($user);
            }

            return view('docs.auth.confirm');
        })->name('confirm');
        Route::put('/confirm/demo-update/{id}', function (Request $request, $id) {
            $name = $request->input('name') ?: 'Pengguna Demo';

            return response()->json([
                'success' => true,
                'message' => "Data pengguna #{$id} ({$name}) berhasil diperbarui setelah konfirmasi sandi/passkey!",
            ]);
        })->middleware([EnsureDemoUserIsLoggedIn::class, 'confirm:60'])->name('confirm.demo_update');
        Route::view('/idle', 'docs.auth.idle')->name('idle');
        Route::view('/two-factor', 'docs.auth.two-factor')->name('two-factor');
        Route::view('/passkey', 'docs.auth.passkey')->name('passkey');
        Route::view('/qr-login', 'docs.auth.qr-login')->name('qr-login');
    });

    Route::prefix('form')->name('form.')->group(function () {
        Route::get('/', [FormController::class, 'index'])->name('index');
        Route::post('/', [FormController::class, 'store'])->name('store');
    });

    Route::prefix('input')->name('input.')->group(function () {
        Route::view('/', 'docs.input.index')->name('index');
        Route::view('/otp', 'docs.input.otp')->name('otp');
        Route::view('/currency', 'docs.input.currency')->name('currency');
        Route::view('/number', 'docs.input.number')->name('number');
        Route::view('/phone', 'docs.input.phone')->name('phone');
        Route::view('/quantity', 'docs.input.quantity')->name('quantity');
        Route::view('/generate', 'docs.input.generate')->name('generate');
        Route::view('/multiple', 'docs.input.multiple')->name('multiple');
        Route::view('/file', 'docs.input.file')->name('file');
        Route::post('/generate/api/code', function (Request $request) {
            $prefix = $request->input('prefix', 'VIBE-');
            $suffix = $request->input('suffix', '');
            $length = max(4, min(32, (int) $request->input('length', 8)));
            $code = $prefix.strtoupper(Str::random($length)).$suffix;

            return response()->json([
                'success' => true,
                'code' => $code,
                'created_at' => now()->toIso8601String(),
            ]);
        })->name('generate.api');
        Route::match(['get', 'post'], '/generate/api/check', function (Request $request) {
            $code = strtoupper(trim($request->input('code', '')));
            $takenList = ['PROMO-USED', 'VIBE-TAKEN', 'TEST-1234', 'DISC-USED', 'TAKEN-999'];
            $isTaken = in_array($code, $takenList)
                || str_contains($code, 'USED')
                || str_contains($code, 'TAKEN');

            return response()->json([
                'available' => ! $isTaken,
                'valid' => ! $isTaken,
                'code' => $code,
                'message' => $isTaken ? "Kode '{$code}' sudah digunakan oleh pengguna lain!" : "Kode '{$code}' tersedia dan belum terpakai.",
            ]);
        })->name('generate.check');
    });

    Route::view('/textarea', 'docs.textarea.index')->name('textarea.index');
    Route::view('/editor', 'docs.editor.index')->name('editor.index');
    Route::get('/select', [SelectController::class, 'index'])->name('select.index');
    Route::get('/select/api', [SelectController::class, 'api'])->name('select.api');
    Route::view('/checkbox', 'docs.checkbox.index')->name('checkbox.index');
    Route::view('/radio', 'docs.radio.index')->name('radio.index');
    Route::view('/switch', 'docs.switch.index')->name('switch.index');
    Route::view('/range', 'docs.range.index')->name('range.index');
    Route::view('/date-time', 'docs.date-time.index')->name('date-time.index');
    Route::view('/dynamic-form', 'docs.dynamic-form.index')->name('dynamic-form.index');

    Route::prefix('filepond')->name('filepond.')->group(function () {
        Route::get('/', [FilepondController::class, 'index'])->name('index');
        Route::get('/download', [FilepondController::class, 'download'])->name('download');
        Route::post('/store', [FilepondController::class, 'requestTest'])->name('store');
        Route::post('/request-test', [FilepondController::class, 'requestTest'])->name('request_test');
        Route::post('/presigned', [FilepondController::class, 'presigned'])->name('presigned');
        Route::put('/local-upload/{key}', [FilepondController::class, 'localUpload'])->name('local_upload');
    });

    Route::get('/editable', [EditableController::class, 'index'])->name('editable.index');
    Route::prefix('editable-demo')->name('editable.demo.')->group(function () {
        Route::patch('/profile', [EditableController::class, 'updateProfile'])->name('profile');
        Route::patch('/items/{id}', [EditableController::class, 'updateItem'])->name('item');
    });

    Route::view('/button', 'docs.button.index')->name('button.index');
    Route::view('/swipe', 'docs.swipe.index')->name('swipe.index');
    Route::get('/button/show-demo', function () {
        return response()->json([
            'id' => 1,
            'name' => 'Masum Parvej',
            'email' => 'masum@hugeicons.com',
            'bio' => 'Senior Product Designer & Frontend Developer. Building high-quality design systems.',
            'bio_html' => '<p class="text-sm">Senior <strong>Product Designer</strong> &amp; <em>Frontend Developer</em> at Hugeicons.</p>',
            'website' => 'https://hugeicons.com',
            'role' => 'admin',
            'is_active' => true,
            'gender' => 'male',
            'skill_level' => 85,
            'min_spent' => '300000.00',
            'birth_date' => '1995-08-17',
            'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150',
            'status' => 'Verified Member',
            'skills' => ['Design Systems', 'Tailwind CSS', 'Alpine.js', 'Laravel Blade'],
            'products' => [
                ['id' => 101, 'name' => 'MacBook Pro M3 Max', 'price' => 'Rp 38.500.000', 'qty' => 1],
                ['id' => 102, 'name' => 'Studio Display 27"', 'price' => 'Rp 24.999.000', 'qty' => 1],
                ['id' => 103, 'name' => 'Magic Keyboard with Touch ID', 'price' => 'Rp 2.450.000', 'qty' => 2],
            ],
        ]);
    })->name('button.show-demo');
    Route::view('/show', 'docs.show.index')->name('show.index');
    Route::view('/dropdown', 'docs.dropdown.index')->name('dropdown.index');
    Route::view('/popover', 'docs.popover.index')->name('popover.index');
    Route::view('/tooltip', 'docs.tooltip.index')->name('tooltip.index');
    Route::view('/context', 'docs.context.index')->name('context.index');
    Route::view('/badge', 'docs.badge.index')->name('badge.index');
    Route::view('/avatar', 'docs.avatar.index')->name('avatar.index');
    Route::view('/image', 'docs.image.index')->name('image.index');
    Route::view('/slider', 'docs.slider.index')->name('slider.index');
    Route::view('/card', 'docs.card.index')->name('card.index');
    Route::view('/separator', 'docs.separator.index')->name('separator.index');
    Route::view('/grid-list', 'docs.grid-list.index')->name('grid-list.index');
    Route::view('/skeleton', 'docs.skeleton.index')->name('skeleton.index');
    Route::view('/empty', 'docs.empty.index')->name('empty.index');
    Route::view('/header', 'docs.header.index')->name('header.index');
    Route::view('/nav', 'docs.nav.index')->name('nav.index');
    Route::view('/breadcrumb', 'docs.breadcrumb.index')->name('breadcrumb.index');
    Route::view('/table', 'docs.table.index')->name('table.index');
    Route::view('/list', 'docs.list.index')->name('list.index');
    Route::view('/grid', 'docs.grid.index')->name('grid.index');
    Route::view('/datatable', 'docs.datatable.index')->name('datatable.index');
    Route::view('/pagination', 'docs.pagination.index')->name('pagination.index');
    Route::view('/stat', 'docs.stat.index')->name('stat.index');
    Route::view('/toc', 'docs.toc.index')->name('toc.index');
    Route::view('/modal', 'docs.modal.index')->name('modal.index');
    Route::view('/alert', 'docs.alert.index')->name('alert.index');
    Route::view('/toast', 'docs.toast.index')->name('toast.index');
    Route::view('/sheet', 'docs.sheet.index')->name('sheet.index');
    Route::view('/tabs', 'docs.tabs.index')->name('tabs.index');
    Route::view('/accordion', 'docs.accordion.index')->name('accordion.index');
    Route::view('/stepper', 'docs.stepper.index')->name('stepper.index');
    Route::view('/highlight', 'docs.highlight.index')->name('highlight.index');
    Route::redirect('/highlightjs', '/docs/blade/highlight')->name('highlightjs.index');
    Route::view('/clipboard', 'docs.clipboard.index')->name('clipboard.index');
    Route::view('/todo', 'docs.todo.index')->name('todo.index');
    Route::view('/calendar', 'docs.calendar.index')->name('calendar.index');
    Route::view('/chat', 'docs.chat.index')->name('chat.index');
    Route::view('/document-editor', 'docs.document-editor.index')->name('document-editor.index');
    Route::post('/document-editor/upload', function (Request $request) {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ]);
        $file = $request->file('image');
        $mime = $file->getMimeType() ?: 'image/png';
        $dataUri = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));

        return response()->json(['url' => $dataUri]);
    })->name('document-editor.upload');

    Route::prefix('todo-demo')->name('todo.demo.')->group(function () {
        Route::post('/reorder', function (Request $request) {
            return response()->json([
                'success' => true,
                'message' => 'Urutan tugas berhasil diperbarui secara realtime via REST API!',
                'items' => $request->input('todos', []),
            ]);
        })->name('reorder');
        Route::patch('/{id}/toggle', function ($id, Request $request) {
            return response()->json([
                'success' => true,
                'id' => $id,
                'completed' => $request->boolean('completed'),
                'message' => "Status tugas #{$id} berhasil diperbarui via API!",
            ]);
        })->name('toggle');
        Route::post('/add', function (Request $request) {
            return response()->json([
                'success' => true,
                'item' => [
                    'id' => 'api-'.time(),
                    'title' => $request->input('title', 'Tugas Baru'),
                    'completed' => false,
                    'group' => $request->input('group'),
                ],
            ]);
        })->name('add');
        Route::delete('/{id}', function ($id) {
            return response()->json(['success' => true, 'id' => $id]);
        })->name('delete');
    });

    Route::prefix('display')->name('display.')->group(function () {
        Route::redirect('/', '/docs/blade/display/qrcode')->name('index');
        Route::view('/qrcode', 'docs.display.qrcode')->name('qrcode');
    });

    Route::get('/chart', function () {
        $monthlyMetrics = SalesMetric::where('category', 'Semua Kategori')->orderBy('id')->get();
        $categoryMetrics = SalesMetric::where('month', 'Total')->orderByDesc('revenue')->get();

        return view('docs.chart.index', compact('monthlyMetrics', 'categoryMetrics'));
    })->name('chart.index');

    Route::get('/dashboard/{view}', [DashboardPageController::class, 'show'])->name('dashboard.show');

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', function () {
            return Auth::check() ? redirect()->route('docs.settings.account') : redirect()->route('docs.settings.appearance');
        })->name('index');

        Route::view('/appearance', 'docs.settings.appearance')->name('appearance');

        Route::middleware(['auth', 'verified'])->group(function () {
            Route::view('/account', 'docs.settings.account')->name('account');

            Route::view('/security', 'docs.settings.security')
                ->middleware('confirm')
                ->name('security');

            Route::get('/passkey', function () {
                if (! config('passkeys.enabled', true)) {
                    return redirect()->route('docs.settings.security');
                }

                return view('docs.settings.security');
            })->middleware('confirm')->name('passkey');

            Route::view('/login-history', 'docs.settings.login-history')->middleware('idle:10')->name('login-history');
        });
    });
    Route::get('/search/catalog', [SearchController::class, 'catalog'])->name('search.catalog');
    Route::get('/search/query', [SearchController::class, 'search'])->name('search.query');
});
