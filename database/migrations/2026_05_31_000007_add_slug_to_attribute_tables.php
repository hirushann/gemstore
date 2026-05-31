<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Attribute tables that need a nullable slug column added.
     * shapes already has slug; gemstone_categories already has slug.
     */
    private array $tables = [
        'basic_colors',
        'trade_colors',
        'origins',
        'locations',
        'treatments',
        'certificates',
        'clarities',
        'cut_grades',
        'selection_types',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && ! Schema::hasColumn($table, 'slug')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->string('slug', 120)->nullable()->after('name');
                });
            }
        }

        // Back-fill slug from existing name values so the column isn't empty
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'slug')) {
                \DB::table($table)->whereNull('slug')->orWhere('slug', '')->get(['id', 'name'])
                    ->each(function ($row) use ($table) {
                        \DB::table($table)->where('id', $row->id)->update(['slug' => Str::slug($row->name)]);
                    });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'slug')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropColumn('slug');
                });
            }
        }
    }
};
