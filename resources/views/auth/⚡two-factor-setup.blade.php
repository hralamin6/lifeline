<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use PragmaRX\Google2FA\Google2FA;

new #[Layout('layouts::app')] #[Title('Two-Factor Authentication')] class extends Component
{
    /** @var string Current UI state: idle | scanning | confirming | codes | enabled */
    public string $state = 'idle';

    /** @var string The plain-text TOTP secret (only held in memory during setup) */
    public string $setupSecret = '';

    /** @var string The QR code as an SVG string */
    public string $qrCodeSvg = '';

    /** @var string The 6-digit code the user types to confirm their authenticator */
    public string $confirmCode = '';

    /** @var array<int, string> Recovery codes shown after confirmation */
    public array $recoveryCodes = [];

    /** @var string Password entered when disabling 2FA */
    public string $disablePassword = '';

    /** @var bool Toggle the disable confirmation form */
    public bool $showDisableForm = false;

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->hasTwoFactorEnabled()) {
            $this->state = 'enabled';
        }
    }

    /**
     * Begin setup: generate a secret and render the QR code.
     */
    public function enableTwoFactor(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => null,
        ])->save();

        $this->setupSecret = $secret;
        $this->qrCodeSvg = $this->buildQrCode($user, $secret);
        $this->state = 'scanning';
    }

    /**
     * Confirm the TOTP code entered by the user.
     */
    public function confirmTwoFactor(): void
    {
        $this->validate(['confirmCode' => ['required', 'digits:6']]);

        /** @var User $user */
        $user = Auth::user();

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            secret: $user->two_factor_secret,
            key: $this->confirmCode
        );

        if (! $valid) {
            $this->addError('confirmCode', __('The provided code is invalid. Please try again.'));

            return;
        }

        $user->forceFill(['two_factor_confirmed_at' => now()])->save();

        $this->recoveryCodes = $user->generateRecoveryCodes();
        $this->confirmCode = '';
        $this->state = 'codes';
    }

    /**
     * Regenerate recovery codes.
     */
    public function regenerateRecoveryCodes(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->recoveryCodes = $user->generateRecoveryCodes();
        $this->state = 'codes';
    }

    /**
     * Disable two-factor authentication after confirming the user's password.
     */
    public function disableTwoFactor(): void
    {
        $this->validate(['disablePassword' => ['required']]);

        /** @var User $user */
        $user = Auth::user();

        if (! Hash::check($this->disablePassword, $user->password)) {
            $this->addError('disablePassword', __('The provided password is incorrect.'));

            return;
        }

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $this->disablePassword = '';
        $this->showDisableForm = false;
        $this->state = 'idle';

        $this->dispatch('notify', message: __('Two-factor authentication has been disabled.'));
    }

    /**
     * Build a QR code SVG string for the given user and secret.
     */
    private function buildQrCode(User $user, string $secret): string
    {
        $google2fa = new Google2FA();

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            company: config('app.name'),
            holder: $user->email,
            secret: $secret
        );

        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
        );

        $writer = new \BaconQrCode\Writer($renderer);

        return $writer->writeString($qrCodeUrl);
    }
}
?>

<div class="max-w-2xl mx-auto py-8 px-4">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-base-content">Two-Factor Authentication</h1>
        <p class="mt-1 text-sm text-base-content/60">
            Add an extra layer of security to your account using an authenticator app.
        </p>
    </div>

    {{-- IDLE: 2FA not enabled --}}
    @if($state === 'idle')
        <x-card>
            <div class="flex items-center gap-4">
                <div class="bg-warning/10 p-3 rounded-full">
                    <x-icon name="o-shield-exclamation" class="w-8 h-8 text-warning" />
                </div>
                <div>
                    <h2 class="font-semibold text-base-content">Two-factor authentication is not enabled</h2>
                    <p class="text-sm text-base-content/60 mt-1">
                        Protect your account by requiring a verification code in addition to your password.
                    </p>
                </div>
            </div>
            <x-slot:actions>
                <x-button
                    wire:click="enableTwoFactor"
                    label="Enable 2FA"
                    icon="o-shield-check"
                    class="btn-primary"
                    spinner="enableTwoFactor"
                />
            </x-slot:actions>
        </x-card>
    @endif

    {{-- SCANNING: QR code shown, waiting for user to scan --}}
    @if($state === 'scanning')
        <x-card title="Scan the QR code">
            <p class="text-sm text-base-content/70 mb-6">
                Open your authenticator app (Google Authenticator, Authy, etc.) and scan the QR code below, then enter the 6-digit code.
            </p>

            <div class="flex flex-col items-center gap-6">
                {{-- QR Code --}}
                <div class="p-4 bg-white rounded-xl shadow-md inline-block">
                    {!! $qrCodeSvg !!}
                </div>

                {{-- Manual entry key --}}
                <div class="w-full">
                    <p class="text-xs text-base-content/50 mb-1">Can't scan? Enter this key manually:</p>
                    <div class="flex items-center gap-2">
                        <code class="flex-1 text-sm bg-base-200 px-3 py-2 rounded-lg font-mono tracking-widest break-all">
                            {{ $setupSecret }}
                        </code>
                    </div>
                </div>

                {{-- Confirmation code input --}}
                <div class="w-full">
                    <x-form wire:submit="confirmTwoFactor">
                        <x-input
                            wire:model="confirmCode"
                            label="Verification Code"
                            placeholder="000000"
                            maxlength="6"
                            inputmode="numeric"
                            icon="o-key"
                            class="text-center tracking-widest text-xl font-mono"
                        />
                        <x-slot:actions>
                            <x-button
                                type="submit"
                                label="Confirm & Enable"
                                icon="o-check-circle"
                                class="btn-primary w-full"
                                spinner="confirmTwoFactor"
                            />
                        </x-slot:actions>
                    </x-form>
                </div>
            </div>
        </x-card>
    @endif

    {{-- CODES: show recovery codes after confirmation --}}
    @if($state === 'codes')
        <x-card>
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-success/10 p-3 rounded-full">
                    <x-icon name="o-shield-check" class="w-8 h-8 text-success" />
                </div>
                <div>
                    <h2 class="font-semibold text-base-content">Two-factor authentication enabled!</h2>
                    <p class="text-sm text-base-content/60">Save your recovery codes in a safe place.</p>
                </div>
            </div>

            <div class="bg-base-200 rounded-xl p-4 mb-4">
                <p class="text-xs text-base-content/50 mb-3 font-medium uppercase tracking-wide">Recovery Codes</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($recoveryCodes as $code)
                        <code class="text-sm font-mono bg-base-100 px-3 py-2 rounded-lg text-center tracking-widest">
                            {{ $code }}
                        </code>
                    @endforeach
                </div>
                <p class="text-xs text-warning mt-4">
                    ⚠ Store these codes somewhere safe. Each code can only be used once. They will <strong>not</strong> be shown again.
                </p>
            </div>

            <x-slot:actions>
                <x-button
                    wire:click="$set('state', 'enabled')"
                    label="Done"
                    icon="o-check"
                    class="btn-success"
                />
            </x-slot:actions>
        </x-card>
    @endif

    {{-- ENABLED: 2FA is active, manage options --}}
    @if($state === 'enabled')
        <div class="flex flex-col gap-4">
            <x-card>
                <div class="flex items-center gap-4">
                    <div class="bg-success/10 p-3 rounded-full">
                        <x-icon name="o-shield-check" class="w-8 h-8 text-success" />
                    </div>
                    <div>
                        <h2 class="font-semibold text-base-content">Two-factor authentication is enabled</h2>
                        <p class="text-sm text-base-content/60 mt-1">
                            Your account is protected with an authenticator app.
                        </p>
                    </div>
                </div>
                <x-slot:actions>
                    <x-button
                        wire:click="regenerateRecoveryCodes"
                        label="Regenerate Recovery Codes"
                        icon="o-arrow-path"
                        class="btn-outline btn-sm"
                        spinner="regenerateRecoveryCodes"
                    />
                    <x-button
                        wire:click="$set('showDisableForm', true)"
                        label="Disable 2FA"
                        icon="o-x-circle"
                        class="btn-error btn-sm btn-outline"
                    />
                </x-slot:actions>
            </x-card>

            {{-- Disable confirmation form --}}
            @if($showDisableForm)
                <x-card title="Confirm to disable">
                    <p class="text-sm text-base-content/70 mb-4">
                        Enter your current password to confirm you want to disable two-factor authentication.
                    </p>
                    <x-form wire:submit="disableTwoFactor">
                        <x-password
                            wire:model="disablePassword"
                            label="Current Password"
                            placeholder="Your password"
                            icon="o-lock-closed"
                            right
                        />
                        <x-slot:actions>
                            <x-button
                                wire:click="$set('showDisableForm', false)"
                                label="Cancel"
                                class="btn-ghost"
                            />
                            <x-button
                                type="submit"
                                label="Disable 2FA"
                                icon="o-x-circle"
                                class="btn-error"
                                spinner="disableTwoFactor"
                            />
                        </x-slot:actions>
                    </x-form>
                </x-card>
            @endif
        </div>
    @endif
</div>
