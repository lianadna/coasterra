<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Weighted site assessment (e.g. mangrove planting suitability per island)
     * shown as a colour-coded table and chart on the landing page.
     * Final grade = sum of (criterion weight x site score).
     */
    public function up(): void
    {
        Schema::create('assessment_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('weight', 6, 3)->default(0);
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        Schema::create('assessment_sites', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // criterion id => score
            $table->json('scores')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        $now = now();

        // Starting data: Kepulauan Seribu assessment supplied by the team.
        $criteria = [
            ['Land Slope', 0.33], ['Species', 0.27], ['Substrate', 0.20],
            ['Salinity (ppt)', 0.13], ['Temperature (°C)', 0.07],
        ];
        $ids = [];
        foreach ($criteria as $i => [$name, $weight]) {
            $ids[] = DB::table('assessment_criteria')->insertGetId([
                'name' => $name, 'weight' => $weight, 'order' => $i + 1,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $sites = [
            'Kelapa Island' => [3, 4, 4, 2, 1],
            'Panggang Island' => [3, 4, 4, 2, 1],
            'Pari Island' => [3, 3, 4, 2, 1],
            'Harapan Island' => [3, 4, 2, 2, 1],
            'Tidung Island' => [3, 3, 3, 2, 1],
            'Untung Jawa Island' => [3, 3, 3, 2, 1],
        ];
        $order = 1;
        foreach ($sites as $name => $scores) {
            DB::table('assessment_sites')->insert([
                'name' => $name,
                'scores' => json_encode(array_combine(array_map('strval', $ids), $scores)),
                'order' => $order++,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Section texts and colour thresholds, editable under Site Content.
        $settings = [
            ['assessment_show', 'Show this section', 'boolean', '1', null],
            ['assessment_subtitle', 'Section Label', 'text', 'Site Assessment', null],
            ['assessment_title', 'Heading', 'text', 'Mangrove Suitability Across Kepulauan Seribu', null],
            ['assessment_text', 'Intro Text', 'textarea', 'Each island is scored per criterion and weighted into a final grade that guides where restoration has the best chance to succeed.', null],
            ['assessment_site_label', 'First Column Label', 'text', 'Island', null],
            ['assessment_high_threshold', 'Red from grade', 'text', '3.0', 'Final grade at or above this is shown red.'],
            ['assessment_mid_threshold', 'Orange from grade', 'text', '2.8', 'Final grade at or above this (and below red) is shown orange; lower is green.'],
            ['assessment_high_label', 'Red legend label', 'text', 'Highest grade', null],
            ['assessment_mid_label', 'Orange legend label', 'text', 'Medium grade', null],
            ['assessment_low_label', 'Green legend label', 'text', 'Lower grade', null],
            ['assessment_source', 'Source / note', 'text', 'Source: Coasterra field survey.', 'Shown under the chart. Leave empty to hide.'],
        ];
        foreach ($settings as $i => [$key, $label, $type, $value, $help]) {
            DB::table('settings')->insertOrIgnore([
                'key' => $key, 'value' => $value, 'group' => 'assessment', 'type' => $type,
                'label' => $label, 'help' => $help, 'order' => 200 + $i,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['assessment-criteria', 'assessment-sites'] as $module) {
            $permission = Permission::firstOrCreate(['name' => "manage {$module}", 'guard_name' => 'web']);
            Role::where('name', 'Admin')->first()?->givePermissionTo($permission);
            Role::where('name', 'Editor')->first()?->givePermissionTo($permission);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        DB::table('settings')->where('group', 'assessment')->delete();
        Permission::whereIn('name', ['manage assessment-criteria', 'manage assessment-sites'])->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Schema::dropIfExists('assessment_sites');
        Schema::dropIfExists('assessment_criteria');
    }
};
