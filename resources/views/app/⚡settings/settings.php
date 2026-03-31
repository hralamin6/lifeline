<?php

use App\Models\Setting;
use App\Services\SettingService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new
#[Title('Site Settings')]
#[Layout('layouts.app')]
class extends Component
{
    use WithFileUploads, Toast;

    public array $settings = [];
    public $site_image;
    public $current_site_image;

    /**
     * Initial data.
     */
    public function mount(SettingService $service): void
    {
        $allSettings = $service->all();
        
        // Define default keys we want to manage
        $keys = ['site_name', 'site_email', 'site_address'];
        
        foreach ($keys as $key) {
            $this->settings[$key] = $allSettings[$key]['value'] ?? '';
        }

        // Handle site_image separately
        $imageSetting = Setting::where('key', 'site_image')->first();
        if ($imageSetting) {
            $this->current_site_image = $imageSetting->getFirstMediaUrl('site_image');
        }
    }

    /**
     * Save settings.
     */
    public function save(SettingService $service): void
    {
        $this->validate([
            'settings.site_name' => 'required|string|max:255',
            'settings.site_email' => 'required|email',
            'settings.site_address' => 'nullable|string',
            'site_image' => 'nullable|image|max:2048',
        ]);

        foreach ($this->settings as $key => $value) {
            $service->set($key, $value, 'string', 'general');
        }

        if ($this->site_image) {
            $imageSetting = Setting::firstOrCreate(['key' => 'site_image'], [
                'type' => 'media',
                'group' => 'general'
            ]);
            
            $imageSetting->clearMediaCollection('site_image');
            $imageSetting->addMedia($this->site_image)->toMediaCollection('site_image');
            
            $this->current_site_image = $imageSetting->getFirstMediaUrl('site_image');
            $this->site_image = null;
        }

        $service->clearCache();
        $this->success('Settings saved successfully!');
    }
};
