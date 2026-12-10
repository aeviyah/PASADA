<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offline_sync_keys', function (Blueprint $table) {
            $table->id();
            $table->string('key', 64)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('action', 20);
            $table->boolean('accepted')->default(false);
            $table->string('message')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_faq_entries', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('keywords');
            $table->string('audience', 20)->default('all');
            $table->text('body');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_faq_entries');
        Schema::dropIfExists('offline_sync_keys');
    }
};
