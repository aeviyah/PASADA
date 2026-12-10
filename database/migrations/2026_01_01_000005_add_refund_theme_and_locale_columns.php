<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dateTime('refund_due_at')->nullable()->index();
            $table->dateTime('refunded_at')->nullable();
            $table->foreignId('refunded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('refund_note', 250)->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('theme_preference', 10)->nullable();
            $table->string('locale', 5)->default('en');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('refunded_by');
            $table->dropColumn(['refund_due_at', 'refunded_at', 'refund_note']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['theme_preference', 'locale']);
        });
    }
};
