<?php

use Livewire\Component;
use Illuminate\Support\Facades\Session;

new class extends Component
{
    public string $currentLocale = 'en';
    
    public array $languages = [
        'en' => ['name' => 'English', 'icon' => 'o-language'],
        'bn' => ['name' => 'বাংলা', 'icon' => 'o-language'],
        'ar' => ['name' => 'العربية', 'icon' => 'o-language'],
    ];

    public function mount()
    {
        $this->currentLocale = Session::get('locale', config('app.locale', 'en'));
    }

    public function setLocale($locale)
    {
        if (array_key_exists($locale, $this->languages)) {
            Session::put('locale', $locale);
            $this->redirect(request()->header('Referer', '/'));
        }
    }
};
?>

<div>
{{-- MOBILE ONLY HEADER (Nested inside content so drawer overlays it natively) --}}
            <x-nav sticky class="lg:hidden border-b border-base-200/50 bg-base-100/70 backdrop-blur-xl z-20 px-2">
                <x-slot:brand class="flex items-center gap-1">
                    <label for="main-drawer" class="btn btn-ghost btn-circle btn-sm text-base-content/80 hover:text-primary transition-colors shadow-none">
                        <x-icon name="o-bars-3" class="w-5 h-5" />
                    </label>
                    <x-app-brand />
                </x-slot:brand>

                <x-slot:actions class="flex items-center gap-0.5 sm:gap-1">
                    <x-button icon="o-magnifying-glass" class="btn-ghost btn-circle btn-sm text-base-content/80 hover:text-primary transition-colors shadow-none" @click.stop="$dispatch('mary-search-open')" />
                    
                    <x-button icon="o-bell" class="btn-ghost btn-circle btn-sm text-base-content/80 hover:text-primary transition-colors relative shadow-none">
                        <span class="absolute top-1 right-1.5 w-1.5 h-1.5 bg-primary rounded-full ring-2 ring-base-100">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                        </span>
                    </x-button>

                    <x-dropdown icon="o-language" class="btn-ghost btn-circle btn-sm text-base-content/80 hover:text-primary transition-colors shadow-none" right no-x-anchor>
                        @foreach($languages as $code => $lang)
                            <x-menu-item 
                                :title="$lang['name']" 
                                wire:click="setLocale('{{ $code }}')" 
                                class="rounded-lg m-1 {{ $currentLocale === $code ? 'text-primary font-bold bg-primary/10' : '' }}" 
                            />
                        @endforeach
                    </x-dropdown>

                    <x-dropdown icon="o-swatch" class="btn-ghost btn-circle btn-sm text-base-content/80 hover:text-primary transition-colors shadow-none" right no-x-anchor>
                        @foreach(['light' => '🌞 ' . __('Light'), 'dark' => '🌙 ' . __('Dark'), 'dim' => '🌑 ' . __('Dim')] as $value => $label)
                            <x-menu-item :title="$label" x-on:click="theme = '{{ $value }}'" x-bind:class="theme === '{{ $value }}' ? 'text-primary font-bold bg-primary/10' : ''" class="rounded-lg m-1" />
                        @endforeach
                    </x-dropdown>
                </x-slot:actions>
            </x-nav>

            {{-- DESKTOP ONLY HEADER --}}
            <x-nav sticky class="hidden lg:flex border-b border-base-200/50 bg-base-100/70 backdrop-blur-xl px-4 lg:px-8 z-20 shrink-0">
                <x-slot:brand>
                    <span class="text-xl font-bold bg-gradient-to-r from-base-content to-base-content/50 bg-clip-text text-transparent">{{ $title ?? '' }}</span>
                </x-slot:brand>

                <x-slot:actions class="flex items-center gap-2">
                    {{-- Desktop Search --}}
                    <label class="input input-sm border border-base-200/50 bg-base-200/30 hover:bg-base-200/80 rounded-full flex items-center gap-2 cursor-pointer w-64 lg:w-[280px] transition-all duration-300 focus-within:w-auto focus-within:lg:w-[360px] focus-within:ring-2 focus-within:ring-primary/20 focus-within:bg-base-100 mr-2 shadow-sm" @click.stop="$dispatch('mary-search-open')">
                        <x-icon name="o-magnifying-glass" class="w-4 h-4 text-base-content/50" />
                        <span class="flex-1 text-left font-medium text-sm text-base-content/50">{{ __('Search everything...') }}</span>
                        <kbd class="kbd kbd-xs bg-base-100/50 border-none text-base-content/40 shadow-none font-sans font-bold">⌘K</kbd>
                    </label>

                    {{-- Notifications --}}
                    <x-button icon="o-bell" class="btn-ghost btn-circle btn-sm text-base-content/80 hover:text-primary transition-colors relative shadow-none hover:bg-base-200/50">
                        <span class="absolute top-1 right-1.5 w-2 h-2 bg-primary flex rounded-full ring-2 ring-base-100">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                        </span>
                    </x-button>

                    <div class="divider divider-horizontal mx-0 h-5 opacity-20"></div>

                    {{-- Language Selector --}}
                    <x-dropdown icon="o-language" class="btn-ghost btn-circle btn-sm text-base-content/80 hover:text-primary transition-colors shadow-none hover:bg-base-200/50" right no-x-anchor>
                        @foreach($languages as $code => $lang)
                            <x-menu-item 
                                :title="$lang['name']" 
                                wire:click="setLocale('{{ $code }}')" 
                                class="rounded-lg m-1 {{ $currentLocale === $code ? 'text-primary font-bold bg-primary/10' : '' }}" 
                            />
                        @endforeach
                    </x-dropdown>

                    {{-- Theme Selector --}}
                    <x-dropdown icon="o-swatch" class="btn-ghost btn-circle btn-sm text-base-content/80 hover:text-primary transition-colors shadow-none hover:bg-base-200/50" right no-x-anchor>
                        @foreach(['light' => '🌞 ' . __('Light'), 'dark' => '🌙 ' . __('Dark'), 'dim' => '🌑 ' . __('Dim')] as $value => $label)
                            <x-menu-item :title="$label" x-on:click="theme = '{{ $value }}'" x-bind:class="theme === '{{ $value }}' ? 'text-primary font-bold bg-primary/10' : ''" class="rounded-lg m-1" />
                        @endforeach
                    </x-dropdown>
                </x-slot:actions>
            </x-nav>
        </div>