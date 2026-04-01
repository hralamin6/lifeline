<div>
    <x-header :title="__('Settings')" separator progress-indicator>
        <x-slot:actions>
            <x-button :label="__('Save')" icon="o-check" class="btn-primary" wire:click="save" />
        </x-slot:actions>
    </x-header>

    <div class="grid gap-8 lg:grid-cols-2">
        <x-card :title="__('General Settings')" shadow>
            <div class="grid gap-4 mt-4">
                <x-input 
                    :label="__('Site Name')" 
                    icon="o-home" 
                    wire:model="settings.site_name" 
                    :placeholder="__('e.g. My Awesome Project')" 
                />
                
                <x-input 
                    :label="__('Site Email')" 
                    icon="o-envelope" 
                    wire:model="settings.site_email" 
                    :placeholder="__('e.g. info@example.com')" 
                />

                <x-textarea 
                    :label="__('Site Address')" 
                    icon="o-map-pin" 
                    wire:model="settings.site_address" 
                    :placeholder="__('e.g. 123 Main St, New York, NY')" 
                    rows="3"
                />
            </div>
        </x-card>

        <x-card :title="__('Branding')" shadow>
            <div class="grid gap-4 mt-4">
                <x-file 
                    :label="__('Site Logo')" 
                    wire:model="site_image" 
                    accept="image/*" 
                    crop-after-change
                >
                    @if($current_site_image && !$site_image)
                        <img src="{{ $current_site_image }}" class="object-cover w-40 h-40 rounded-lg shadow-sm" />
                    @elseif($site_image)
                        <img src="{{ $site_image->temporaryUrl() }}" class="object-cover w-40 h-40 rounded-lg shadow-sm" />
                    @else
                        <div class="flex items-center justify-center w-40 h-40 border-2 border-dashed rounded-lg bg-base-200">
                            <x-icon name="o-photo" class="w-12 h-12 text-base-content/20" />
                        </div>
                    @endif
                </x-file>
                
                <p class="text-xs text-base-content/60">
                    {{ __('Max size: 2MB. Recommended dimensions: 512x512px.') }}
                </p>
            </div>
        </x-card>
    </div>
</div>
@assets
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
@endassets