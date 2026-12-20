<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Progress reports posted on a campaign (e.g. "500 mangrove seedlings
     * planted"), shown to donors on the campaign pages.
     */
    public function up(): void
    {
        Schema::create('camping_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camping_id')->constrained('campings')->cascadeOnDelete();
            $table->date('date')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camping_updates');
    }
};
