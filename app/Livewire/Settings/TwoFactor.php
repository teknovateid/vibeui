<?php

namespace App\Livewire\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Teknovate\VibeUi\Vibe;

class TwoFactor extends Component
{
    /**
     * Apakah 2FA TOTP aktif untuk user.
     */
    #[Locked]
    public bool $totpEnabled = false;

    /**
     * Apakah 2FA Email aktif untuk user.
     */
    #[Locked]
    public bool $emailEnabled = false;

    /**
     * Apakah salah satu metode 2FA (TOTP atau Email) sedang aktif.
     */
    #[Locked]
    public bool $enabled = false;

    /**
     * Email terdaftar user yang disamarkan (masked).
     */
    #[Locked]
    public string $userEmail = '';

    /**
     * Status login user (true jika guest).
     */
    #[Locked]
    public bool $isGuest = false;

    /**
     * Langkah setup saat ini (0: input OTP / scan QR, 1: tampilkan recovery codes).
     */
    public int $step = 0;

    /**
     * Metode 2FA yang sedang disetup atau dipilih ('totp' atau 'email').
     */
    public string $selectedMethod = 'totp';

    /**
     * Base32 secret key untuk TOTP.
     */
    #[Locked]
    public string $secretKey = '';

    /**
     * URL otpauth:// untuk QR code TOTP.
     */
    #[Locked]
    public string $qrCodeUrl = '';

    /**
     * Kode OTP 6 digit yang diinput oleh user.
     */
    public string $code = '';

    /**
     * Pesan feedback verifikasi / kesalahan.
     */
    public ?string $feedback = null;

    /**
     * Tipe alert feedback ('info', 'error', 'success').
     */
    public string $feedbackType = 'info';

    /**
     * Daftar kode pemulihan cadangan (recovery codes).
     */
    #[Locked]
    public array $recoveryCodes = [];

    /**
     * Sisa detik cooldown untuk kirim ulang kode OTP email.
     */
    public int $cooldown = 0;

    /**
     * Apakah kode OTP email sudah terkirim pada sesi modal saat ini.
     */
    public bool $emailOtpSent = false;

    /**
     * Apakah secret key berhasil disalin ke clipboard.
     */
    public bool $copiedSecret = false;

    /**
     * =========================================================================
     * PENGATURAN KONFIRMASI KATA SANDI (PASSWORD CONFIRMATION - CARA A)
     * =========================================================================
     *
     * Jika diaktifkan (`true`), pengguna wajib mengonfirmasi kata sandi terlebih
     * dahulu sebelum dapat menjalankan tindakan sensitif 2FA (seperti memulai setup,
     * melihat recovery codes, membuat ulang kode, atau menonaktifkan 2FA).
     *
     * -------------------------------------------------------------------------
     * PANDUAN UNTUK DEVELOPER (CARA MENONAKTIFKAN FITUR INI):
     * -------------------------------------------------------------------------
     * Anda dapat menonaktifkan proteksi konfirmasi kata sandi ini dengan salah
     * satu dari 3 cara berikut:
     *
     * 1. Melalui Properti Class (Komponen Ini):
     *    Ubah nilai properti `$requirePasswordConfirmation` di bawah menjadi `false`:
     *    public bool $requirePasswordConfirmation = false;
     *
     * 2. Melalui File Konfigurasi (config/vibe.php):
     *    Atur pada array 'auth':
     *    'confirm_password_for_2fa' => false,
     *
     * 3. Melalui Environment Variable (.env):
     *    Tambahkan di file .env:
     *    VIBE_CONFIRM_PASSWORD_FOR_2FA=false
     * =========================================================================
     */
    #[Locked]
    public bool $requirePasswordConfirmation = true;

    /**
     * Durasi toleransi waktu konfirmasi kata sandi dalam detik (default: 300 detik / 5 menit).
     * Selama durasi ini belum berakhir sejak konfirmasi terakhir, aksi sensitif dapat
     * dijalankan langsung tanpa meminta konfirmasi kata sandi ulang.
     */
    #[Locked]
    public int $passwordConfirmationTimeout = 300;

    /**
     * Lifecycle boot hook. Enforce server-configured password confirmation rules on every Livewire request.
     */
    public function boot(): void
    {
        $this->requirePasswordConfirmation = (bool) config('vibe.auth.confirm_password_for_2fa', true);
        $this->passwordConfirmationTimeout = (int) config('vibe.auth.password_timeout', 300);
    }

    /**
     * Lifecycle mount hook.
     */
    public function mount(): void
    {
        // Baca pengaturan dari config/vibe.php (default: true)
        $this->requirePasswordConfirmation = (bool) config('vibe.auth.confirm_password_for_2fa', true);
        $this->passwordConfirmationTimeout = (int) config('vibe.auth.password_timeout', 300);

        $this->refreshStatus();
    }

    /**
     * Refresh status 2FA dari user aktif.
     */
    public function refreshStatus(): void
    {
        /** @var User|null $user */
        $user = Auth::user();
        $this->isGuest = ! Auth::check();

        if ($user) {
            $this->totpEnabled = $user->hasTwoFactorEnabled('totp');
            $this->emailEnabled = $user->hasTwoFactorEnabled('email');
            $this->enabled = $this->totpEnabled || $this->emailEnabled;
            $this->userEmail = $user->email ? Vibe::twoFactor()->maskEmail($user->email) : '';

            // Cek apakah ada cooldown setup email yang masih aktif
            $cooldownKey = '2fa_cooldown_setup_email_' . $user->getAuthIdentifier();
            if (Cache::has($cooldownKey)) {
                $remaining = (int) Cache::get($cooldownKey) - time();
                if ($remaining > 0) {
                    $this->cooldown = $remaining;
                    $this->emailOtpSent = true;
                } else {
                    Cache::forget($cooldownKey);
                    $this->cooldown = 0;
                    $this->emailOtpSent = false;
                }
            }
        } else {
            $this->totpEnabled = false;
            $this->emailEnabled = false;
            $this->enabled = false;
            $this->userEmail = '';
            $this->cooldown = 0;
            $this->emailOtpSent = false;
        }
    }

    /**
     * Accessor untuk mengecek apakah salah satu metode 2FA sedang aktif.
     */
    public function enabled(): bool
    {
        return $this->totpEnabled || $this->emailEnabled;
    }

    public function getEnabledProperty(): bool
    {
        return $this->totpEnabled || $this->emailEnabled;
    }

    /**
     * Memulai proses setup 2FA TOTP (Authenticator App).
     */
    public function setupTotp(): void
    {
        // Verifikasi konfirmasi password sebelum memulai setup (Cara A)
        if (! $this->ensurePasswordIsConfirmed()) {
            return;
        }

        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.login_required'), type: 'warning');
            return;
        }

        $manager = Vibe::twoFactor();
        $authenticator = $user->twoFactorAuthenticators()->firstOrNew(['method' => 'totp']);

        if (! $authenticator->isConfirmed() || empty($authenticator->secret)) {
            $authenticator->secret = $manager->generateSecretKey();
            if (! $user->twoFactorAuthenticators()->where('is_default', true)->exists()) {
                $authenticator->is_default = true;
            }
            $authenticator->save();
        }

        $appName = config('app.name', 'Vibe UI');
        $this->secretKey = $manager->sanitizeSecret($authenticator->secret);
        $this->qrCodeUrl = $manager->qrCodeUrl($appName, $user->email ?? $user->username, $authenticator->secret);
        $this->selectedMethod = 'totp';
        $this->step = 0;
        $this->code = '';
        $this->feedback = null;
        $this->resetErrorBag();

        $this->dispatch('open-modal', 'modal-2fa-totp');
    }

    /**
     * Memulai proses setup 2FA Email.
     */
    public function setupEmail(): void
    {
        // Verifikasi konfirmasi password sebelum memulai setup (Cara A)
        if (! $this->ensurePasswordIsConfirmed()) {
            return;
        }

        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.login_required'), type: 'warning');
            return;
        }

        if (empty($user->email)) {
            $this->feedbackType = 'error';
            $this->feedback = __('vibe/settings.two_factor.email_not_found');
            $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.email_not_found'), type: 'error');
            return;
        }

        $this->selectedMethod = 'email';
        $this->step = 0;
        $this->code = '';
        $this->resetErrorBag();

        // 1. Cek cooldown 60 detik di Cache: jika masih aktif, jangan buat OTP atau kirim email lagi
        $cooldownKey = '2fa_cooldown_setup_email_' . $user->getAuthIdentifier();
        if (Cache::has($cooldownKey)) {
            $remaining = (int) Cache::get($cooldownKey) - time();
            if ($remaining > 0) {
                $this->cooldown = $remaining;
                $this->emailOtpSent = true;
                $this->feedbackType = 'info';
                $this->feedback = __('vibe/settings.two_factor.otp_already_sent', ['seconds' => $remaining]);
                $this->dispatch('start-cooldown', seconds: $remaining);
                $this->dispatch('open-modal', 'modal-2fa-email');
                return;
            }
        }

        // 2. Cek rate limiter: batasi maksimal 5 permintaan per 15 menit
        $throttleKey = 'two-factor-setup-email-rate:' . $user->getAuthIdentifier();
        $rateLimiter = app(\Illuminate\Cache\RateLimiter::class);

        if ($rateLimiter->tooManyAttempts($throttleKey, 5)) {
            $seconds = $rateLimiter->availableIn($throttleKey);
            $this->cooldown = $seconds;
            $this->feedbackType = 'error';
            $this->feedback = __('vibe/settings.two_factor.too_many_requests', ['minutes' => ceil($seconds / 60)]);
            $this->dispatch('start-cooldown', seconds: $seconds);
            $this->dispatch('open-modal', 'modal-2fa-email');
            return;
        }

        $rateLimiter->hit($throttleKey, 900);
        Cache::put($cooldownKey, time() + 60, now()->addSeconds(60));

        $manager = Vibe::twoFactor();
        $otp = $manager->createOtpForUser($user, 'email', 10);
        $manager->sendEmailOtp($user, $otp, 10);

        $this->cooldown = 60;
        $this->emailOtpSent = true;
        $this->feedbackType = 'info';
        $this->feedback = __('vibe/settings.two_factor.code_sent');
        $this->dispatch('start-cooldown', seconds: 60);
        $this->dispatch('open-modal', 'modal-2fa-email');
    }

    /**
     * Kirim ulang kode OTP Email dengan rate limit throttling.
     */
    public function resendEmailOtp(): void
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user || empty($user->email)) {
            return;
        }

        // 1. Cek cooldown 60 detik di Cache
        $cooldownKey = '2fa_cooldown_setup_email_' . $user->getAuthIdentifier();
        if (Cache::has($cooldownKey)) {
            $remaining = (int) Cache::get($cooldownKey) - time();
            if ($remaining > 0) {
                $this->cooldown = $remaining;
                $this->feedbackType = 'info';
                $this->feedback = __('vibe/settings.two_factor.wait_seconds', ['seconds' => $remaining]);
                $this->dispatch('start-cooldown', seconds: $remaining);
                return;
            }
        }

        // 2. Cek rate limiter: batasi maksimal 5 permintaan per 15 menit
        $throttleKey = 'two-factor-setup-email-rate:' . $user->getAuthIdentifier();
        $rateLimiter = app(\Illuminate\Cache\RateLimiter::class);

        if ($rateLimiter->tooManyAttempts($throttleKey, 5)) {
            $seconds = $rateLimiter->availableIn($throttleKey);
            $this->cooldown = $seconds;
            $this->feedbackType = 'error';
            $this->feedback = __('vibe/settings.two_factor.wait_minutes', ['minutes' => ceil($seconds / 60)]);
            $this->dispatch('start-cooldown', seconds: $seconds);
            return;
        }

        $rateLimiter->hit($throttleKey, 900);
        Cache::put($cooldownKey, time() + 60, now()->addSeconds(60));

        $manager = Vibe::twoFactor();
        $otp = $manager->createOtpForUser($user, 'email', 10);
        $manager->sendEmailOtp($user, $otp, 10);

        $this->cooldown = 60;
        $this->emailOtpSent = true;
        $this->feedbackType = 'info';
        $this->feedback = __('vibe/settings.two_factor.new_code_sent');
        $this->dispatch('start-cooldown', seconds: 60);
        $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.new_code_sent_toast'), type: 'success');
    }

    /**
     * Konfirmasi kode verifikasi OTP (TOTP atau Email) dan aktifkan 2FA.
     */
    public function confirmTwoFactor(?string $method = null, ?string $code = null): void
    {
        if ($method) {
            $this->selectedMethod = $method;
        }
        if ($code) {
            $this->code = $code;
        }

        $this->validate([
            'code' => ['required', 'string', 'min:6'],
        ], [], [
            'code' => __('auth/two_factor.code'),
        ]);

        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $throttleKey = 'confirm-2fa:' . $user->getAuthIdentifier() . '|' . request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 6)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->feedbackType = 'error';
            $this->feedback = __('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)]);
            $this->addError('code', $this->feedback);
            return;
        }

        $manager = Vibe::twoFactor();

        if ($this->selectedMethod === 'email') {
            $valid = $manager->verifyOtpForUser($user, 'email', $this->code);
            if (! $valid) {
                RateLimiter::hit($throttleKey, 60);
                $this->feedbackType = 'error';
                $this->feedback = __('vibe/settings.two_factor.invalid_or_expired_code');
                $this->addError('code', $this->feedback);
                return;
            }
            RateLimiter::clear($throttleKey);

            $authenticator = $user->twoFactorAuthenticators()->firstOrNew(['method' => 'email']);
            $recoveryCodes = $user->twoFactorAuthenticators()->whereNotNull('recovery_codes')->value('recovery_codes')
                ?: $user->generateTwoFactorRecoveryCodes();

            $authenticator->recovery_codes = $recoveryCodes;
            if (! $user->twoFactorAuthenticators()->where('is_default', true)->exists()) {
                $authenticator->is_default = true;
            }
            $authenticator->markAsConfirmed();
            $authenticator->touchUsage();

            Cache::forget('2fa_cooldown_setup_email_' . $user->getAuthIdentifier());

            $this->emailEnabled = true;
            $this->enabled = true;
            $this->emailOtpSent = false;
            $this->cooldown = 0;
            $this->recoveryCodes = $recoveryCodes;
            $this->step = 1;
            $this->feedback = null;
            $this->code = '';
            $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.email_2fa_enabled_toast'), type: 'success');
            return;
        }

        // Default: TOTP
        $authenticator = $user->twoFactorAuthenticators()->where('method', 'totp')->first();
        if (! $authenticator || ! $authenticator->secret) {
            $this->feedbackType = 'error';
            $this->feedback = __('vibe/settings.two_factor.start_setup_first');
            $this->addError('code', $this->feedback);
            return;
        }

        $valid = $manager->verifyOtp($authenticator->secret, $this->code);
        if (! $valid) {
            RateLimiter::hit($throttleKey, 60);
            $this->feedbackType = 'error';
            $this->feedback = __('vibe/settings.two_factor.invalid_totp_code');
            $this->addError('code', $this->feedback);
            return;
        }
        RateLimiter::clear($throttleKey);

        $recoveryCodes = $user->twoFactorAuthenticators()->whereNotNull('recovery_codes')->value('recovery_codes')
            ?: $user->generateTwoFactorRecoveryCodes();

        $authenticator->recovery_codes = $recoveryCodes;
        if (! $user->twoFactorAuthenticators()->where('is_default', true)->exists()) {
            $authenticator->is_default = true;
        }
        $authenticator->markAsConfirmed();
        $authenticator->touchUsage();

        $this->totpEnabled = true;
        $this->enabled = true;
        $this->recoveryCodes = $recoveryCodes;
        $this->step = 1;
        $this->feedback = null;
        $this->code = '';
        $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.totp_2fa_enabled_toast'), type: 'success');
    }

    /**
     * Nonaktifkan metode 2FA tertentu (dihapus satu per satu).
     */
    public function disable(string $method): void
    {
        if (! in_array($method, ['totp', 'email', 'whatsapp', 'sms'])) {
            return;
        }

        // Verifikasi konfirmasi password sebelum menonaktifkan 2FA (Cara A)
        if (! $this->ensurePasswordIsConfirmed()) {
            return;
        }

        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $user->twoFactorAuthenticators()->where('method', $method)->delete();
        $message = __('vibe/settings.two_factor.method_disabled_toast', ['method' => strtoupper($method)]);

        if ($method === 'totp') {
            $this->totpEnabled = false;
        }

        if ($method === 'email') {
            $this->emailEnabled = false;
            Cache::forget('2fa_cooldown_setup_email_' . $user->getAuthIdentifier());
            $this->emailOtpSent = false;
            $this->cooldown = 0;
        }

        $this->enabled = $user->twoFactorAuthenticators()->exists();

        if ($this->enabled && ! $user->twoFactorAuthenticators()->where('is_default', true)->exists()) {
            $user->twoFactorAuthenticators()->first()?->update(['is_default' => true]);
        }

        $this->dispatch('vibe-toast', message: $message, type: 'info');
    }

    /**
     * Ambil daftar kode pemulihan cadangan yang aktif.
     */
    public function getRecoveryCodes(): void
    {
        // Verifikasi konfirmasi password sebelum melihat kode pemulihan (Cara A)
        if (! $this->ensurePasswordIsConfirmed()) {
            return;
        }

        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $authenticator = $user->twoFactorAuthenticators()->whereNotNull('recovery_codes')->first();
        if (! $authenticator) {
            $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.not_enabled_error'), type: 'error');
            return;
        }

        $this->recoveryCodes = $authenticator->recovery_codes ?? [];
        $this->dispatch('open-modal', 'modal-2fa-recovery');
    }

    /**
     * Buat ulang (regenerasi) kode pemulihan baru.
     */
    public function regenerateRecoveryCodes(): void
    {
        // Verifikasi konfirmasi password sebelum mereset kode pemulihan (Cara A)
        if (! $this->ensurePasswordIsConfirmed()) {
            return;
        }

        /** @var User|null $user */
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $authenticator = $user->twoFactorAuthenticators()->whereNotNull('confirmed_at')->first();
        if (! $authenticator) {
            $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.not_enabled_error'), type: 'error');
            return;
        }

        $recoveryCodes = $user->generateTwoFactorRecoveryCodes();
        $authenticator->recovery_codes = $recoveryCodes;
        $authenticator->save();

        $this->recoveryCodes = $recoveryCodes;
        $this->dispatch('vibe-toast', message: __('vibe/settings.two_factor.recovery_codes_regenerated_toast'), type: 'success');
    }

    /**
     * Memeriksa apakah kata sandi pengguna baru saja dikonfirmasi (Cara A).
     * Jika belum atau sesi konfirmasi telah kedaluwarsa, pengguna akan
     * secara otomatis dialihkan ke halaman /confirm-password.
     *
     * -------------------------------------------------------------------------
     * PANDUAN UNTUK DEVELOPER:
     * -------------------------------------------------------------------------
     * Untuk menonaktifkan pengecekan ini:
     * 1. Ubah properti `$requirePasswordConfirmation = false;` di atas, atau
     * 2. Set 'confirm_password_for_2fa' => false di config/vibe.php, atau
     * 3. Set VIBE_CONFIRM_PASSWORD_FOR_2FA=false di .env
     *
     * @return bool True jika terkonfirmasi atau proteksi dinonaktifkan, False jika dialihkan.
     */
    protected function ensurePasswordIsConfirmed(): bool
    {
        $requireConfirmation = (bool) config('vibe.auth.confirm_password_for_2fa', $this->requirePasswordConfirmation);
        $timeout = (int) config('vibe.auth.password_timeout', $this->passwordConfirmationTimeout);

        // Lewati pengecekan jika proteksi dinonaktifkan oleh developer
        if (! $requireConfirmation) {
            return true;
        }

        $confirmedAt = session('auth.password_confirmed_at');
        $now = time();

        // Cek apakah belum pernah konfirmasi atau sudah melewati batas timeout
        if (! $confirmedAt || ($now - (int) $confirmedAt) >= $timeout) {
            // Simpan target URL agar setelah konfirmasi berhasil, user kembali ke halaman pengaturan
            $targetRoute = \Illuminate\Support\Facades\Route::has('docs.settings.security')
                ? 'docs.settings.security'
                : (\Illuminate\Support\Facades\Route::has('settings.security') ? 'settings.security' : null);

            $fallback = $targetRoute ? route($targetRoute) : url('/');
            $intended = request()->header('referer') ?: $fallback;
            session()->put('url.intended', $intended);
            session()->put('auth.target_route', $targetRoute ?: $intended);

            $confirmUrl = \Illuminate\Support\Facades\Route::has('password.confirm')
                ? route('password.confirm')
                : url('/confirm-password');

            $this->redirect($confirmUrl, navigate: true);

            return false;
        }

        return true;
    }

    public function render()
    {
        return view('livewire.settings.two-factor');
    }
}
