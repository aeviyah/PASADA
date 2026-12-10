<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique();
            $table->foreignId('route_id')->constrained()->restrictOnDelete();
            $table->foreignId('trolley_id')->constrained()->restrictOnDelete();
            $table->foreignId('driver_id')->constrained('driver_profiles')->restrictOnDelete();
            $table->dateTime('departs_at')->index();
            $table->dateTime('arrives_at');
            $table->string('status', 20)->default('scheduled')->index();
            $table->unsignedSmallInteger('current_sequence')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique();
            $table->foreignId('passenger_id')->constrained('passenger_profiles')->restrictOnDelete();
            $table->foreignId('trip_id')->constrained()->restrictOnDelete();
            $table->foreignId('origin_station_id')->constrained('stations')->restrictOnDelete();
            $table->foreignId('destination_station_id')->constrained('stations')->restrictOnDelete();
            $table->unsignedSmallInteger('quantity');
            $table->decimal('fare_each', 10, 2);
            $table->decimal('total', 10, 2);
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->restrictOnDelete();
            $table->string('rider_name', 120);
            $table->timestamps();
        });

        Schema::create('qr_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_passenger_id')->unique()->constrained()->restrictOnDelete();
            $table->string('reference', 24)->unique();
            $table->string('nonce', 32);
            $table->char('token_hash', 64)->unique();
            $table->string('status', 20)->default('valid');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('boarding_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_passenger_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('station_id')->constrained()->restrictOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('boarded_at');
            $table->timestamps();
        });

        Schema::create('alighting_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_passenger_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('station_id')->constrained()->restrictOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('alighted_at');
            $table->timestamps();
        });

        Schema::create('tracking_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->restrictOnDelete();
            $table->foreignId('station_id')->constrained()->restrictOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('status_histories', function (Blueprint $table) {
            $table->id();
            $table->morphs('subject');
            $table->string('status', 20);
            $table->string('note')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('driver_id')->constrained('driver_profiles')->restrictOnDelete();
            $table->string('title', 120);
            $table->text('details');
            $table->string('status', 20)->default('open');
            $table->timestamps();
        });

        Schema::create('driver_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('driver_profiles')->restrictOnDelete();
            $table->dateTime('time_in');
            $table->dateTime('time_out')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['driver_attendances', 'incidents', 'status_histories', 'tracking_updates', 'alighting_records', 'boarding_records', 'qr_tickets', 'booking_passengers', 'bookings', 'trips'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
