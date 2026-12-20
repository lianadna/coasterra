<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Journals, reports and policy briefs produced by Coasterra, shown in
     * the "Our Publications" section.
     */
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('cover')->nullable();
            $table->string('title');
            $table->string('authors')->nullable();
            $table->string('venue')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('type', 30)->default('journal');
            $table->text('abstract')->nullable();
            $table->string('doi')->nullable();
            $table->string('url')->nullable();
            $table->string('file')->nullable();
            $table->boolean('featured')->default(false);
            $table->timestamps();
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $permission = Permission::firstOrCreate(['name' => 'manage publications', 'guard_name' => 'web']);
        Role::where('name', 'Admin')->first()?->givePermissionTo($permission);
        Role::where('name', 'Editor')->first()?->givePermissionTo($permission);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::where('name', 'manage publications')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Schema::dropIfExists('publications');
    }
};
