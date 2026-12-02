<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('icon_key', 40)->default('tooth');
            $table->string('price_label', 120)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('services')->insert([
            ['name' => 'Pemeriksaan & Konsultasi', 'description' => 'Pemeriksaan menyeluruh dan rencana perawatan yang disesuaikan.', 'icon_key' => 'stethoscope', 'price_label' => 'Mulai Rp 100.000', 'is_active' => true],
            ['name' => 'Scaling Gigi', 'description' => 'Membersihkan karang gigi agar gusi dan napas tetap sehat.', 'icon_key' => 'sparkles', 'price_label' => 'Mulai Rp 199.000', 'is_active' => true],
            ['name' => 'Tambal Gigi', 'description' => 'Perawatan gigi berlubang dengan bahan tambal berkualitas.', 'icon_key' => 'tooth', 'price_label' => 'Mulai Rp 250.000', 'is_active' => true],
            ['name' => 'Bleaching', 'description' => 'Mencerahkan warna gigi dengan prosedur yang diawasi dokter.', 'icon_key' => 'wand', 'price_label' => 'Mulai Rp 1.499.000', 'is_active' => true],
            ['name' => 'Perawatan Behel', 'description' => 'Pilihan perawatan ortodonti untuk membantu merapikan susunan gigi.', 'icon_key' => 'braces', 'price_label' => 'Mulai Rp 3.500.000', 'is_active' => true],
            ['name' => 'Cabut Gigi', 'description' => 'Pencabutan gigi dengan pemeriksaan dan penanganan yang cermat.', 'icon_key' => 'extraction', 'price_label' => 'Konsultasi dahulu', 'is_active' => true],
        ]);

        Schema::create('service_page_settings', function (Blueprint $table) {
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
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_page_settings');
        Schema::dropIfExists('services');
    }
};
