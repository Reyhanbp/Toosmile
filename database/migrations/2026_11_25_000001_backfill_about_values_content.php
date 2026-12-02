<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('about_page_settings')) {
            return;
        }

        $content = Schema::hasTable('about_values')
            ? DB::table('about_values')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->pluck('title')->implode("\n")
            : '';
        if (! DB::table('about_page_settings')->exists()) {
            $now = now();
            DB::table('about_page_settings')->insert([
                'hero_eyebrow' => 'Tentang Toosmile', 'hero_title' => 'Perawatan gigi yang terasa lebih nyaman',
                'hero_description' => 'Toosmile Dental hadir untuk membantu keluarga menjaga kesehatan gigi melalui layanan yang ramah, penjelasan yang mudah dipahami, dan perawatan yang direncanakan sesuai kebutuhan pasien.',
                'hero_background' => 'white', 'hero_image_path' => null, 'section_background' => 'light-blue',
                'intro_eyebrow' => 'Tentang Klinik Kami', 'intro_title' => 'Mendampingi setiap langkah menuju senyum sehat',
                'intro_description' => 'Kami percaya kunjungan ke dokter gigi bisa menjadi pengalaman yang tenang. Karena itu, tim kami siap mendengarkan kekhawatiranmu dan menjelaskan setiap langkah perawatan.',
                'cta_label' => 'Hubungi kami', 'values_title' => 'Komitmen Kami',
                'values_content' => $content ?: "Penjelasan perawatan yang terbuka dan mudah dipahami.\nLingkungan klinik yang bersih, steril, dan nyaman.\nRencana perawatan personal berdasarkan hasil pemeriksaan dokter.",
                'company_name' => 'TooSmile Dental Clinic', 'address' => null, 'phone' => '081224671419', 'email' => null, 'business_hours' => null,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        } elseif ($content !== '') {
            DB::table('about_page_settings')->whereNull('values_content')->update(['values_content' => $content]);
        }

        Schema::dropIfExists('about_values');
    }

    public function down(): void
    {
        if (Schema::hasTable('about_values')) {
            return;
        }
        Schema::create('about_values', function (Blueprint $table) {
            $table->id(); $table->string('title', 180); $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0); $table->boolean('is_active')->default(true); $table->timestamps();
        });
        if (Schema::hasTable('about_page_settings')) {
            $now = now();
            foreach (DB::table('about_page_settings')->whereNotNull('values_content')->get() as $setting) {
                foreach (array_filter(array_map('trim', preg_split('/\\r\\n|\\r|\\n/', $setting->values_content))) as $order => $title) {
                    DB::table('about_values')->insert(['title' => $title, 'description' => null, 'sort_order' => $order + 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now]);
                }
            }
        }
    }
};
