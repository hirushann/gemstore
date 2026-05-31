<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Run order matters — attributes must exist before gemstones.
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('🔷 Seeding Gemstone Catalogue database...');
        $this->command->info('');

        $this->call([
            // 1. Admin users + Spatie roles
            AdminUserSeeder::class,

            // 2. Currencies (needed by orders)
            CurrencySeeder::class,

            // 3. Gemstone attribute lookups (shapes, colors, origins, etc.)
            AttributeSeeder::class,

            // 4. Categories (needs clean attribute tables)
            CategorySeeder::class,

            // 5. Sample gemstones (needs attributes + categories)
            GemstoneSeeder::class,

            // 6. CMS pages
            CmsPageSeeder::class,

            // 7. Site settings
            SettingSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('✅  Database seeding complete!');
        $this->command->info('');
        $this->command->info('🔑  Login credentials:');
        $this->command->line('    Super Admin: superadmin@gemstone.test / password');
        $this->command->line('    Admin:       admin@gemstone.test / password');
        $this->command->line('    Editor:      editor@gemstone.test / password');
        $this->command->info('');
    }
}
