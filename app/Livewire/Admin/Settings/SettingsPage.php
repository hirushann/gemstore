<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class SettingsPage extends Component
{
    use WithFileUploads;

    // ── General ──────────────────────────────────────────────────────────────
    public string $site_name   = '';
    public string $admin_email = '';
    public        $logo_file   = null;
    public ?string $logo_current = null;

    // ── Contact ───────────────────────────────────────────────────────────────
    public string $contact_email     = '';
    public string $phone             = '';
    public string $whatsapp_number   = '';
    public string $company_address   = '';
    public string $whatsapp_template = '';

    // ── Commerce ──────────────────────────────────────────────────────────────
    public string $shipping_text       = '';
    public string $return_policy_text  = '';

    // ── SEO ───────────────────────────────────────────────────────────────────
    public string $seo_default_title       = '';
    public string $seo_default_description = '';

    // ── Social ────────────────────────────────────────────────────────────────
    public string $social_facebook  = '';
    public string $social_instagram = '';
    public string $social_youtube   = '';
    public string $social_linkedin  = '';
    public string $social_tiktok    = '';

    // ── Technical ─────────────────────────────────────────────────────────────
    public string $google_analytics_id = '';
    public string $meta_pixel_id       = '';

    public function mount(): void
    {
        \Illuminate\Support\Facades\Gate::authorize('manage-settings');

        // Load all settings into properties
        $settings = Setting::pluck('value', 'key')->toArray();

        $this->site_name              = $settings['site_name'] ?? '';
        $this->admin_email            = $settings['admin_email'] ?? '';
        $this->logo_current           = $settings['logo'] ?? null;
        $this->contact_email          = $settings['contact_email'] ?? '';
        $this->phone                  = $settings['phone'] ?? '';
        $this->whatsapp_number        = $settings['whatsapp_number'] ?? '';
        $this->company_address        = $settings['company_address'] ?? '';
        $this->whatsapp_template      = $settings['whatsapp_template'] ?? '';
        $this->shipping_text          = $settings['shipping_text'] ?? '';
        $this->return_policy_text     = $settings['return_policy_text'] ?? '';
        $this->seo_default_title      = $settings['seo_default_title'] ?? '';
        $this->seo_default_description = $settings['seo_default_description'] ?? '';
        $this->social_facebook        = $settings['social_facebook'] ?? '';
        $this->social_instagram       = $settings['social_instagram'] ?? '';
        $this->social_youtube         = $settings['social_youtube'] ?? '';
        $this->social_linkedin        = $settings['social_linkedin'] ?? '';
        $this->social_tiktok          = $settings['social_tiktok'] ?? '';
        $this->google_analytics_id    = $settings['google_analytics_id'] ?? '';
        $this->meta_pixel_id          = $settings['meta_pixel_id'] ?? '';
    }

    public function save(): void
    {
        $this->validate([
            'site_name'                => 'required|string|max:255',
            'admin_email'              => 'required|email|max:255',
            'contact_email'            => 'nullable|email|max:255',
            'seo_default_title'        => 'nullable|string|max:60',
            'seo_default_description'  => 'nullable|string|max:160',
            'social_facebook'          => 'nullable|url|max:255',
            'social_instagram'         => 'nullable|url|max:255',
            'social_youtube'           => 'nullable|url|max:255',
            'social_linkedin'          => 'nullable|url|max:255',
            'social_tiktok'            => 'nullable|url|max:255',
            'logo_file'                => 'nullable|image|max:2048',
        ]);

        // Handle logo upload
        $logoValue = $this->logo_current;
        if ($this->logo_file) {
            if ($logoValue) Storage::disk('public')->delete($logoValue);
            $logoValue = $this->logo_file->store('settings', 'public');
            $this->logo_current = $logoValue;
            $this->logo_file = null;
        }

        $map = [
            'site_name'                => ['value' => $this->site_name,              'type' => 'text',     'group' => 'general'],
            'admin_email'              => ['value' => $this->admin_email,             'type' => 'text',     'group' => 'general'],
            'logo'                     => ['value' => $logoValue,                     'type' => 'image',    'group' => 'general'],
            'contact_email'            => ['value' => $this->contact_email,           'type' => 'text',     'group' => 'contact'],
            'phone'                    => ['value' => $this->phone,                   'type' => 'text',     'group' => 'contact'],
            'whatsapp_number'          => ['value' => $this->whatsapp_number,         'type' => 'text',     'group' => 'contact'],
            'company_address'          => ['value' => $this->company_address,         'type' => 'textarea', 'group' => 'contact'],
            'whatsapp_template'        => ['value' => $this->whatsapp_template,       'type' => 'textarea', 'group' => 'contact'],
            'shipping_text'            => ['value' => $this->shipping_text,           'type' => 'textarea', 'group' => 'policy'],
            'return_policy_text'       => ['value' => $this->return_policy_text,      'type' => 'textarea', 'group' => 'policy'],
            'seo_default_title'        => ['value' => $this->seo_default_title,       'type' => 'text',     'group' => 'seo'],
            'seo_default_description'  => ['value' => $this->seo_default_description, 'type' => 'textarea', 'group' => 'seo'],
            'social_facebook'          => ['value' => $this->social_facebook,         'type' => 'text',     'group' => 'social'],
            'social_instagram'         => ['value' => $this->social_instagram,        'type' => 'text',     'group' => 'social'],
            'social_youtube'           => ['value' => $this->social_youtube,          'type' => 'text',     'group' => 'social'],
            'social_linkedin'          => ['value' => $this->social_linkedin,         'type' => 'text',     'group' => 'social'],
            'social_tiktok'            => ['value' => $this->social_tiktok,           'type' => 'text',     'group' => 'social'],
            'google_analytics_id'      => ['value' => $this->google_analytics_id,     'type' => 'text',     'group' => 'technical'],
            'meta_pixel_id'            => ['value' => $this->meta_pixel_id,           'type' => 'text',     'group' => 'technical'],
        ];

        foreach ($map as $key => $meta) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $meta['value'] ?: null, 'type' => $meta['type'], 'group' => $meta['group']]
            );
        }

        $this->js("Flux.toast('Settings saved successfully.')");
    }

    public function render(): View
    {
        return view('livewire.admin.settings.settings-page');
    }
}
