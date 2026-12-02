<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->json('operating_days')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('doctor_id')->nullable()->after('service')->constrained()->nullOnDelete();
            $table->time('preferred_time')->nullable()->after('preferred_date');
            $table->unique(['doctor_id', 'preferred_date', 'preferred_time'], 'bookings_doctor_date_time_unique');
        });

        Schema::create('booking_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_eyebrow', 120);
            $table->string('hero_title', 255);
            $table->text('hero_description');
            $table->string('form_title', 255);
            $table->text('form_description');
            $table->text('notice')->nullable();
            $table->unsignedSmallInteger('slot_minutes')->default(30);
            $table->unsignedSmallInteger('booking_window_days')->default(60);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_page_settings');
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique('bookings_doctor_date_time_unique');
            $table->dropConstrainedForeignId('doctor_id');
            $table->dropColumn('preferred_time');
        });
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['operating_days', 'start_time', 'end_time']);
        });
    }
};
