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
     * Points on the "mangrove distribution" map of Indonesia: every site the
     * Coasterra team has explored or planted, with its numbers and dates.
     */
    public function up(): void
    {
        Schema::create('mangrove_sites', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('region')->nullable();
            $table->text('detail_location')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedInteger('mangrove_count')->default(0);
            $table->string('species')->nullable();
            $table->date('date')->nullable();
            $table->string('status', 20)->default('planted');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        // Placeholder data (to be replaced from the admin panel).
        $now = now();
        DB::table('mangrove_sites')->insert([
            [
                'name' => 'Pulau Kelapa',
                'region' => 'Kepulauan Seribu, DKI Jakarta',
                'detail_location' => 'North-east coast of Pulau Kelapa, Kepulauan Seribu Utara',
                'latitude' => -5.6550000, 'longitude' => 106.5680000,
                'mangrove_count' => 2500, 'species' => 'Rhizophora mucronata',
                'date' => '2026-08-17', 'status' => 'planted',
                'description' => 'Community planting with local fishers on the island\'s sheltered shoreline.',
                'order' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'name' => 'Demak',
                'region' => 'Central Java',
                'detail_location' => 'Desa Timbulsloko, Kecamatan Sayung, Kabupaten Demak',
                'latitude' => -6.8950000, 'longitude' => 110.4870000,
                'mangrove_count' => 5000, 'species' => 'Avicennia marina, Rhizophora apiculata',
                'date' => '2026-09-05', 'status' => 'planted',
                'description' => 'Restoration belt to slow coastal erosion and tidal flooding around Sayung.',
                'order' => 2, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $permission = Permission::firstOrCreate(['name' => 'manage mangrove-sites', 'guard_name' => 'web']);
        Role::where('name', 'Admin')->first()?->givePermissionTo($permission);
        Role::where('name', 'Editor')->first()?->givePermissionTo($permission);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::where('name', 'manage mangrove-sites')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Schema::dropIfExists('mangrove_sites');
    }
};
