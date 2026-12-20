<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        // Contact form: who is writing, about what, and attached proposals.
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('organization')->nullable()->after('number');
            $table->string('subject')->nullable()->after('organization');
            $table->json('attachments')->nullable()->after('message');
        });

        // Events get their own picture instead of borrowing the campaign's.
        Schema::table('events', function (Blueprint $table) {
            $table->string('image')->nullable()->after('id');
        });

        // Blog approval: writers submit, editors/admins publish.
        // Existing posts were already live, so they start as published.
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('status', 20)->default('published')->after('description');
            $table->text('review_note')->nullable()->after('status');
            $table->timestamp('published_at')->nullable()->after('review_note');
            $table->index('status');
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $publish = Permission::firstOrCreate(['name' => 'publish blogs', 'guard_name' => 'web']);
        $manageBlogs = Permission::firstOrCreate(['name' => 'manage blogs', 'guard_name' => 'web']);
        foreach (['camping-updates', 'offline-donations'] as $module) {
            Permission::firstOrCreate(['name' => "manage {$module}", 'guard_name' => 'web']);
        }

        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web'])->givePermissionTo(Permission::all());
        Role::where('name', 'Editor')->first()?->givePermissionTo($publish);

        // Writer: may only write blog posts, which wait for approval.
        Role::firstOrCreate(['name' => 'Writer', 'guard_name' => 'web'])->syncPermissions([$manageBlogs]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Role::where('name', 'Writer')->delete();
        Permission::whereIn('name', ['publish blogs', 'manage camping-updates', 'manage offline-donations'])->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'review_note', 'published_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['organization', 'subject', 'attachments']);
        });
    }
};
