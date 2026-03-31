<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Models\Setting;

class AppBrand extends Component
{
    public string $name;
    public ?string $logo = null;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->name = setting('site_name', 'Laravel');
        
        $imageSetting = Setting::where('key', 'site_image')->first();
        if ($imageSetting) {
            $this->logo = $imageSetting->getFirstMediaUrl('site_image');
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'HTML'
                <a href="/" wire:navigate>
                    <!-- Hidden when collapsed -->
                    <div {{ $attributes->class(["hidden-when-collapsed"]) }}>
                        <div class="flex items-center gap-3 w-fit">
                            @if($logo)
                                <img src="{{ $logo }}" class="w-8 h-8 rounded-lg shadow-sm" alt="{{ $name }} logo" />
                            @else
                                <x-icon name="o-square-3-stack-3d" class="w-8 h-8 text-primary" />
                            @endif
                            <span class="font-black text-2xl tracking-tight bg-gradient-to-br from-primary to-accent bg-clip-text text-transparent">
                                {{ $name }}
                            </span>
                        </div>
                    </div>

                    <!-- Display when collapsed -->
                    <div class="flex items-center gap-3 w-fit display-when-collapsed hidden">
                        @if($logo)
                            <img src="{{ $logo }}" class="w-6 h-6 rounded-md shadow-sm" alt="{{ $name }} icon" />
                        @else
                            <x-icon name="o-square-3-stack-3d" class="w-8 h-8 text-primary" />
                        @endif
                    </div>
                </a>
            HTML;
    }
}
