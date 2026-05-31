<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use Illuminate\Database\Seeder;

class CmsPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['title' => 'About Us',                'slug' => 'about-us',               'sort_order' => 1,  'status' => 'published'],
            ['title' => 'Contact Us',              'slug' => 'contact-us',             'sort_order' => 2,  'status' => 'published'],
            ['title' => 'Payment Methods',         'slug' => 'payment-methods',        'sort_order' => 3,  'status' => 'published'],
            ['title' => 'Return Policy',           'slug' => 'return-policy',          'sort_order' => 4,  'status' => 'published'],
            ['title' => 'Shipping & Insurance',    'slug' => 'shipping-insurance',     'sort_order' => 5,  'status' => 'published'],
            ['title' => 'Tax / Duty / VAT / GST',  'slug' => 'tax-duty-vat-gst',      'sort_order' => 6,  'status' => 'published'],
            ['title' => 'Warranty & Guarantee',   'slug' => 'warranty-guarantee',     'sort_order' => 7,  'status' => 'published'],
            ['title' => 'FAQs',                    'slug' => 'faqs',                   'sort_order' => 8,  'status' => 'published'],
            ['title' => 'Certification',           'slug' => 'certification',          'sort_order' => 9,  'status' => 'published'],
            ['title' => 'Treatment Information',   'slug' => 'treatment-information',  'sort_order' => 10, 'status' => 'published'],
            ['title' => 'Wholesale Terms',         'slug' => 'wholesale-terms',        'sort_order' => 11, 'status' => 'draft'],
            ['title' => 'Privacy Policy',          'slug' => 'privacy-policy',         'sort_order' => 12, 'status' => 'published'],
            ['title' => 'Terms of Use',            'slug' => 'terms-of-use',           'sort_order' => 13, 'status' => 'published'],
        ];

        foreach ($pages as $data) {
            CmsPage::firstOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'content'          => "<p>This is the {$data['title']} page. Content to be edited by admin.</p>",
                    'meta_title'       => $data['title'],
                    'meta_description' => "Our {$data['title']} page.",
                ])
            );
        }

        $this->command->info('✅  ' . count($pages) . ' CMS pages seeded.');
    }
}
