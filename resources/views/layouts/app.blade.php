@extends('layouts.base')

@section('body')

{{-- Root Container --}}
<div class="h-[100dvh] flex flex-col font-sans antialiased bg-base-200/50 dark:bg-base-200 overflow-hidden">

    {{-- APP MAIN AREA --}}
    <x-main full-width class="flex-1 min-h-0">
        
        {{-- SIDEBAR --}}
         @persist('sidebar')
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 border-r border-base-200 flex flex-col h-full">
           
                {{-- Desktop Brand --}}
                <div class="hidden lg:block p-5 pt-4 shrink-0">
                    <x-app-brand />
                </div>

                {{-- Scrollable Sidebar Contents --}}
                <div class="flex-1 overflow-y-auto pb-20 scrollbar-hide">
                    <x-menu activate-by-route class="px-2">
                        
                        {{-- User Profile in Sidebar (Moved back to fix mobile) --}}
                        @if($user = auth()->user())
                            <x-list-item :item="$user" value="name" sub-value="email" no-separator no-hover class="!my-0 mb-4 rounded bg-base-200/50">
                                <x-slot:avatar>
                                    <div class="avatar">
                                        <div class="w-10 h-10 rounded-full bg-base-300">
                                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="object-cover" />
                                        </div>
                                    </div>
                                </x-slot:avatar>
                                <x-slot:actions>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                    <x-button icon="o-power" class="btn-circle btn-ghost btn-xs text-error shadow-none" tooltip-left="logoff" no-wire-navigate onclick="document.getElementById('logout-form').submit();" />
                                </x-slot:actions>
                            </x-list-item>
                        @endif

                        <x-menu-separator/>

                        <x-menu-item title="Dashboard" icon="o-home" :link="route('app.dashboard')" route="app.dashboard" wire:navigate />
                        
                        <x-menu-separator />
                        
                        <x-menu-sub title="Configuration" icon="o-cog-6-tooth">
                            <x-menu-item title="Store Settings" icon="o-adjustments-horizontal" :link="route('app.settings')" route="app.settings" wire:navigate />
                            @auth
                                <x-menu-item title="Privacy & Security" icon="o-shield-check" :link="route('two-factor.setup')" route="two-factor.setup" wire:navigate />
                            @endauth
                            @can('view roles')
                                <x-menu-item title="Roles" icon="o-shield-check" :link="route('app.roles')" route="app.roles" wire:navigate />
                            @endcan
                            @can('assign roles')
                                <x-menu-item title="User Roles" icon="o-users" link="{{ route('app.user-roles') }}" wire:navigate />
                            @endcan
                        </x-menu-sub>

                    </x-menu>
                </div>
         
        </x-slot:sidebar>
         @endpersist
        {{-- CONTENT --}}
        <x-slot:content class="bg-base-200/50 flex flex-col h-full !p-0">
            
            <livewire:app-header />

            {{-- Main Scrollable Content --}}
            <div class="flex-1 overflow-y-auto">
                <main class="p-4 lg:p-8 relative">
                    @yield('content')
                    @isset($slot)
                        {{ $slot }}
                    @endisset
                </main>
            </div>
            
        </x-slot:content>
    </x-main>

    {{-- Global UI Components --}}
    <x-spotlight shortcut="meta.k" />
    <x-toast />
</div>
@endsection
