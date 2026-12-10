<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ai_logs') && ! Schema::hasColumn('ai_logs', 'response')) {
            Schema::table('ai_logs', function (Blueprint $table) { $table->text('response')->nullable()->after('prompt'); });
        }
        if (Schema::hasTable('incidents') && ! Schema::hasColumn('incidents', 'evidence_path')) {
            Schema::table('incidents', function (Blueprint $table) { $table->string('evidence_path')->nullable(); });
        }

        if (! Schema::hasTable('notification_preferences')) {
            Schema::create('notification_preferences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('event_key', 80);
                $table->boolean('in_app')->default(true);
                $table->boolean('email')->default(false);
                $table->timestamps();
                $table->unique(['user_id', 'event_key']);
            });
        }

        if (! Schema::hasTable('trolley_photos')) {
            Schema::create('trolley_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('trolley_id')->constrained()->cascadeOnDelete();
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('path');
                $table->string('mime_type', 80);
                $table->unsignedInteger('size_bytes')->default(0);
                $table->boolean('is_approved')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('account_data_requests')) {
            Schema::create('account_data_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->restrictOnDelete();
                $table->string('request_type', 30); // access, correction, anonymization
                $table->text('details')->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('handled_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('route_change_logs')) {
            Schema::create('route_change_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('route_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('reason');
                $table->json('before_data')->nullable();
                $table->json('after_data')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('route_change_logs');
        Schema::dropIfExists('account_data_requests');
        Schema::dropIfExists('trolley_photos');
        Schema::dropIfExists('notification_preferences');
    }
};
