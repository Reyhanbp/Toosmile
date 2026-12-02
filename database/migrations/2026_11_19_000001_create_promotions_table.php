<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('offer_label', 180);
            $table->string('icon_key', 40)->default('sparkles');
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('promotions')->insert([
            ['title' => 'Paket Senyum Sehat', 'description' => 'Pemeriksaan dan scaling untuk memulai perawatan gigimu.', 'offer_label' => 'Paket mulai Rp 299.000', 'icon_key' => 'tooth', 'is_active' => true],
            ['title' => 'Konsultasi Behel', 'description' => 'Konsultasi awal untuk mengetahui pilihan dan rencana perawatan ortodonti.', 'offer_label' => 'Konsultasi awal tersedia', 'icon_key' => 'braces', 'is_active' => true],
            ['title' => 'Perawatan Keluarga', 'description' => 'Atur kunjungan keluarga dalam satu jadwal yang lebih praktis.', 'offer_label' => 'Tanyakan paket keluarga', 'icon_key' => 'family', 'is_active' => true],
        ]);

        Schema::create('promotion_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_eyebrow', 120);
            $table->string('hero_title', 255);
            $table->text('hero_description');
            $table->string('hero_background', 30)->default('white');
            $table->string('hero_image_path')->nullable();
            $table->string('section_eyebrow', 120);
            $table->string('section_title', 255);
            $table->text('section_description')->nullable();
            $table->string('section_background', 30)->default('light-blue');
            $table->string('terms_note', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotion_page_settings');
        Schema::dropIfExists('promotions');
    }
};
