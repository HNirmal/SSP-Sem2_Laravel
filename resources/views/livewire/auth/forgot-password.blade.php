<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('A reset link will be sent if the account exists.'));
    }
}; ?>

<x-slot name="title">
    {{ __('Eye-Tec Computers | Forgot Password') }}
</x-slot>

<div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
    <style>
        /* Ensure input focus color is #FF0000 for flux:input fields */
        flux\:input input:focus,
        flux\:input input:focus-visible {
            outline: none;
            border-color: #FF0000 !important;
            box-shadow: 0 0 0 2px #FF000033;
        }
    </style>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Forgot password')" :description="__('Enter your email to receive a password reset link')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
            <!-- Email Address -->
            <flux:input
                wire:model="email"
                :label="__('Email Address')"
                type="email"
                required
                autofocus
                placeholder="email@example.com"
                class="focus:border-[#FF0000] focus:ring-[#FF0000]" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full text-white border-none" style="background-color:#FF0000;transition:background-color 0.2s;" onmouseover="this.style.backgroundColor='#E60000'" onmouseout="this.style.backgroundColor='#FF0000'">
                    {{ __('Email password reset link') }}
                </flux:button>
            </div>

            <!-- Separator and Back Button -->
            <div class="flex items-center">
                <hr class="flex-grow border-gray-300">
                <span class="mx-2 text-gray-500 text-sm">or</span>
                <hr class="flex-grow border-gray-300">
            </div>
            <div class="flex items-center justify-end">
                <a href="{{ route('login') }}" class="w-full text-center text-gray-500 text-sm hover:underline transition-colors">Back to Login</a>
            </div>
        </form>
    </div>
</div>