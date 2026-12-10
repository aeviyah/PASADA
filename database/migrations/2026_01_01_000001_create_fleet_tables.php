<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $table->string('code', 20)->unique();
            $table->text('license_number')->nullable();
            $table->timestamps();
        });

        Schema::create('passenger_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $table->string('code', 20)->unique();
            $table->timestamps();
        });

        Schema::create('trolleys', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('fleet_number', 20)->unique();
            $table->string('plate', 12)->unique();
            $table->string('model', 80);
            $table->unsignedSmallInteger('capacity');
            $table->string('status', 20)->default('active')->index();
            $table->foreignId('driver_id')->nullable()->constrained('driver_profiles')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('trolley_appearances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trolley_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->json('config');
            $table->string('status', 20)->default('draft')->index();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('reason')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['trolley_id', 'version']);
        });

        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trolley_id')->constrained()->restrictOnDelete();
            $table->string('description');
            $table->date('scheduled_on');
            $table->date('completed_on')->nullable();
            $table->decimal('cost', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('landmark')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('route_stations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('station_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('sequence_number');
            $table->unsignedSmallInteger('minutes_from_start')->default(0);
            $table->boolean('is_checkpoint')->default(true);
            $table->timestamps();
            $table->unique(['route_id', 'station_id']);
            $table->unique(['route_id', 'sequence_number']);
        });

        Schema::create('fare_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->unique()->constrained()->restrictOnDelete();
            $table->decimal('base_fare', 10, 2);
            $table->decimal('per_station', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['fare_rules', 'route_stations', 'stations', 'routes', 'maintenance_records', 'trolley_appearances', 'trolleys', 'passenger_profiles', 'driver_profiles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
