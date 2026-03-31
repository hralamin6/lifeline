<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use PragmaRX\Google2FA\Google2FA;

new #[Layout('layouts::auth')] #[Title('Two-Factor Authentication')] class extends Component
{
    /** @var string TOTP code input */
    public string $code = '';

    /** @var string Recovery code input */
    public string $recoveryCode = '';

    /** @var bool Toggle between TOTP mode and recovery code mode */
    public bool $useRecovery = false;

    /**
     * Verify a 6-digit TOTP code from the authenticator app.
     */
    public function verifyCode(): void
    {
        $this->validate(['code' => ['required', 'digits:6']]);

        /** @var User $user */
        $user = Auth::user()->fresh();

        $google2fa = new Google2FA;

        $valid = $google2fa->verifyKey(
            secret: $user->two_factor_secret,
            key: $this->code
        );

        if (! $valid) {
            $this->addError('code', __('The provided code is invalid. Please try again.'));

            return;
        }

        session(['two_factor_passed' => true]);

        $this->redirect(session()->pull('url.intended', route('web.home')), navigate: false);
    }

    /**
     * Verify a single-use recovery code.
     */
    public function verifyRecoveryCode(): void
    {
        $this->validate(['recoveryCode' => ['required', 'string']]);

        /** @var User $user */
        $user = Auth::user()->fresh();

        // Support pasting a single code OR the full block (all codes space-separated).
        // Try each whitespace-separated token until one matches.
        $tokens = preg_split('/\s+/', strtoupper(trim($this->recoveryCode)), flags: PREG_SPLIT_NO_EMPTY);

        foreach ($tokens as $token) {
            if ($user->useRecoveryCode($token)) {
                session(['two_factor_passed' => true]);

                $this->redirect(session()->pull('url.intended', route('web.home')), navigate: false);

                return;
            }
        }

        $this->addError('recoveryCode', __('The provided recovery code is invalid or has already been used.'));
    }
}
?>

<div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-indigo-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-900 dark:to-indigo-950">
    <div class="w-full max-w-md">
        {{-- Header --}}
        <div class="text-center mb-8">
            <a href="{{ route('web.home') }}" wire:navigate class="inline-block">
                <x-logo class="w-auto h-16 mx-auto text-indigo-600 dark:text-indigo-400" />
            </a>

            <div class="mt-6 inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 dark:bg-indigo-900/30">
                <x-icon name="o-shield-check" class="w-8 h-8 text-indigo-600 dark:text-indigo-400" />
            </div>

            <h2 class="mt-4 text-2xl font-bold">
                <span class="bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-400 dark:to-purple-400 bg-clip-text text-transparent">
                    {{ __('Two-Factor Verification') }}
                </span>
            </h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                @if(! $useRecovery)
                    {{ __('Enter the 6-digit code from your authenticator app.') }}
                @else
                    {{ __('Enter one of your emergency recovery codes.') }}
                @endif
            </p>
        </div>

        <x-card class="shadow-2xl backdrop-blur-sm">
            @if(! $useRecovery)
                {{-- TOTP code verification --}}
                <x-form wire:submit="verifyCode">
                    <x-input
                        wire:model="code"
                        id="totp-code"
                        label="{{ __('Authentication Code') }}"
                        placeholder="000000"
                        maxlength="6"
                        inputmode="numeric"
                        autofocus
                        icon="o-key"
                        class="text-center tracking-widest text-xl font-mono"
                    />

                    <x-slot:actions>
                        <x-button
                            type="submit"
                            label="{{ __('Verify') }}"
                            icon="o-arrow-right"
                            class="btn-primary w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 border-0 shadow-lg"
                            spinner="verifyCode"
                        />
                    </x-slot:actions>
                </x-form>
            @else
                {{-- Recovery code verification --}}
                <x-form wire:submit="verifyRecoveryCode">
                    <x-input
                        wire:model.live="recoveryCode"
                        id="recovery-code"
                        label="{{ __('Recovery Code') }}"
                        placeholder="e.g. ABCD-EFGH (paste one or the full list)"
                        icon="o-lock-open"
                        class="font-mono tracking-widest"
                    />

                    <x-slot:actions>
                        <x-button
                            type="submit"
                            label="{{ __('Use Recovery Code') }}"
                            icon="o-arrow-right"
                            class="btn-primary w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 border-0 shadow-lg"
                            spinner="verifyRecoveryCode"
                        />
                    </x-slot:actions>
                </x-form>
            @endif

            {{-- Toggle --}}
            <div class="text-center mt-4">
                @if(! $useRecovery)
                    <x-button
                        wire:click="$set('useRecovery', true)"
                        label="{{ __('Use a recovery code') }}"
                        class="btn-ghost btn-sm text-indigo-600 dark:text-indigo-400"
                    />
                @else
                    <x-button
                        wire:click="$set('useRecovery', false)"
                        label="{{ __('Use authenticator app instead') }}"
                        class="btn-ghost btn-sm text-indigo-600 dark:text-indigo-400"
                    />
                @endif
            </div>
        </x-card>
    </div>
</div>
