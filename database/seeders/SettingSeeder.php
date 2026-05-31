<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ── General ────────────────────────────────────────────────────
            ['key' => 'site_name',          'value' => 'Gemstone Catalogue',    'type' => 'text',     'group' => 'general', 'label' => 'Site Name'],
            ['key' => 'logo',               'value' => null,                    'type' => 'image',    'group' => 'general', 'label' => 'Site Logo'],
            ['key' => 'favicon',            'value' => null,                    'type' => 'image',    'group' => 'general', 'label' => 'Favicon'],
            ['key' => 'admin_email',        'value' => 'admin@gemstone.test',   'type' => 'text',     'group' => 'general', 'label' => 'Admin Notification Email'],
            ['key' => 'default_currency',   'value' => 'USD',                   'type' => 'text',     'group' => 'general', 'label' => 'Default Currency'],

            // ── Contact ────────────────────────────────────────────────────
            ['key' => 'contact_email',      'value' => 'info@gemstone.test',    'type' => 'text',     'group' => 'contact', 'label' => 'Contact Email'],
            ['key' => 'phone',              'value' => '+1 (555) 000-0000',     'type' => 'text',     'group' => 'contact', 'label' => 'Phone Number'],
            ['key' => 'whatsapp_number',    'value' => '+15550000000',          'type' => 'text',     'group' => 'contact', 'label' => 'WhatsApp Number'],
            ['key' => 'whatsapp_template',  'value' => 'Hello! I am interested in this gemstone: {gemstone_title} ({gemstone_sku}). Please provide more information.', 'type' => 'textarea', 'group' => 'contact', 'label' => 'WhatsApp Message Template'],
            ['key' => 'company_address',    'value' => '123 Gem Street, Bangkok 10500, Thailand', 'type' => 'textarea', 'group' => 'contact', 'label' => 'Company Address'],

            // ── Social ─────────────────────────────────────────────────────
            ['key' => 'social_facebook',    'value' => null, 'type' => 'text', 'group' => 'social', 'label' => 'Facebook URL'],
            ['key' => 'social_instagram',   'value' => null, 'type' => 'text', 'group' => 'social', 'label' => 'Instagram URL'],
            ['key' => 'social_twitter',     'value' => null, 'type' => 'text', 'group' => 'social', 'label' => 'Twitter / X URL'],
            ['key' => 'social_youtube',     'value' => null, 'type' => 'text', 'group' => 'social', 'label' => 'YouTube URL'],
            ['key' => 'social_linkedin',    'value' => null, 'type' => 'text', 'group' => 'social', 'label' => 'LinkedIn URL'],

            // ── Policy ─────────────────────────────────────────────────────
            ['key' => 'shipping_text',      'value' => 'We ship worldwide via fully insured courier (FedEx, DHL). All shipments are fully insured and tracked.', 'type' => 'textarea', 'group' => 'policy', 'label' => 'Shipping Info (short)'],
            ['key' => 'return_policy_text', 'value' => 'Returns accepted within 7 days of receipt, subject to conditions. Please contact us before returning.', 'type' => 'textarea', 'group' => 'policy', 'label' => 'Return Policy (short)'],

            // ── SEO ────────────────────────────────────────────────────────
            ['key' => 'seo_default_title',       'value' => 'Gemstone Catalogue — Fine Natural Gemstones', 'type' => 'text',     'group' => 'seo', 'label' => 'Default Meta Title'],
            ['key' => 'seo_default_description', 'value' => 'Browse our premium selection of fine natural gemstones including rubies, sapphires, emeralds and more. Investment grade stones, certified by leading laboratories.', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Default Meta Description'],
        ];

        foreach ($settings as $data) {
            Setting::firstOrCreate(['key' => $data['key']], $data);
        }

        Setting::clearCache();

        $this->command->info('✅  ' . count($settings) . ' settings seeded.');
    }
}
