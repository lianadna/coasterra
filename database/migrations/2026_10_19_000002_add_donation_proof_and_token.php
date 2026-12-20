<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Settings shown on the donation page and used for notifications. */
    private const SETTINGS = [
        // key, label, type, help
        ['donation_bank_name', 'Bank Name', 'text', 'e.g. BCA, Mandiri, BNI.'],
        ['donation_account_number', 'Account Number', 'text', null],
        ['donation_account_name', 'Account Holder Name', 'text', null],
        ['donation_instructions', 'Transfer Instructions', 'textarea', 'Shown under the bank details on the donation page.'],
        ['donation_notify_email', 'Notify Admin Email', 'text', 'New donations (with transfer proof) are emailed here. Leave empty to skip.'],
    ];

    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            // Unguessable key for the donor's thank-you / certificate page.
            $table->string('token', 40)->nullable()->unique()->after('id');
            $table->text('message')->nullable()->after('status');
        });

        Schema::table('payments', function (Blueprint $table) {
            // Transfer proof, stored on the private disk.
            $table->string('proof')->nullable()->after('code');
        });

        $now = now();
        foreach (self::SETTINGS as $order => [$key, $label, $type, $help]) {
            DB::table('settings')->insertOrIgnore([
                'key' => $key, 'value' => null, 'group' => 'donation', 'type' => $type,
                'label' => $label, 'help' => $help, 'order' => 100 + $order,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', array_column(self::SETTINGS, 0))->delete();

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('proof');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropUnique(['token']);
            $table->dropColumn(['token', 'message']);
        });
    }
};
