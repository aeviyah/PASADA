<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained()->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('method', 20)->default('cash');
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('paid_at')->index();
            $table->timestamps();
        });

        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->unique()->constrained()->restrictOnDelete();
            $table->string('reference', 24)->unique();
            $table->timestamps();
        });

        Schema::create('driver_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('driver_profiles')->restrictOnDelete();
            $table->decimal('total', 10, 2);
            $table->foreignId('processed_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('paid_at');
            $table->timestamps();
        });

        Schema::create('driver_earnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('driver_profiles')->restrictOnDelete();
            $table->foreignId('trip_id')->unique()->constrained()->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->json('rule_snapshot');
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });

        Schema::create('driver_payout_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_payout_id')->constrained()->restrictOnDelete();
            $table->foreignId('driver_earning_id')->unique()->constrained()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->string('comment', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->text('body');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->string('value', 500);
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 60);
            $table->string('entity', 80)->nullable();
            $table->string('details')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('login_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('success');
            $table->string('ip', 45)->nullable();
            $table->string('device', 160)->nullable();
            $table->timestamps();
        });

        Schema::create('export_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 160);
            $table->string('format', 8);
            $table->timestamps();
        });

        Schema::create('ai_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('intent', 40);
            $table->string('prompt', 500);
            $table->string('engine', 20)->default('local');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['ai_logs', 'export_logs', 'login_histories', 'activity_logs', 'system_settings', 'announcements', 'notifications', 'feedback', 'driver_payout_items', 'driver_earnings', 'driver_payouts', 'receipts', 'payments'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
