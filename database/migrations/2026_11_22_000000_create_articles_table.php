<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 120)->default('Tips Kesehatan');
            $table->text('summary');
            $table->longText('content');
            $table->string('cover_image_path')->nullable();
            $table->unsignedSmallInteger('read_minutes')->default(5);
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['is_published', 'published_at']);
        });

        DB::table('articles')->insert([
            ['title' => 'Cara menyikat gigi yang benar', 'slug' => 'cara-menyikat-gigi-yang-benar', 'category' => 'Tips Kesehatan', 'summary' => 'Gunakan sikat berbulu lembut dan bersihkan seluruh permukaan gigi dengan gerakan perlahan selama dua menit.', 'content' => "Menyikat gigi dengan cara yang tepat membantu membersihkan plak dan menjaga kesehatan gusi. Gunakan sikat berbulu lembut dan pasta gigi berfluorida.\n\nArahkan sikat ke batas antara gigi dan gusi dengan kemiringan sekitar 45 derajat. Sikat permukaan luar, dalam, dan permukaan kunyah dengan gerakan kecil yang lembut. Luangkan sekitar dua menit untuk seluruh bagian mulut.\n\nSikat gigi dua kali sehari, terutama sebelum tidur. Ganti sikat gigi setiap tiga sampai empat bulan atau ketika bulunya mulai mekar. Bila gusi sering berdarah atau terasa nyeri, jadwalkan pemeriksaan dengan dokter gigi.", 'read_minutes' => 5, 'is_published' => true, 'published_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Kapan sebaiknya melakukan scaling?', 'slug' => 'kapan-sebaiknya-melakukan-scaling', 'category' => 'Perawatan Gigi', 'summary' => 'Pemeriksaan rutin membantu dokter menentukan waktu scaling sesuai kondisi gigi dan gusi setiap pasien.', 'content' => "Scaling adalah tindakan untuk membersihkan karang gigi yang tidak dapat dihilangkan hanya dengan menyikat gigi. Karang gigi yang menumpuk dapat mengiritasi gusi dan membuat gusi mudah berdarah.\n\nJadwal scaling berbeda untuk setiap orang. Dokter akan memeriksa kondisi gigi, gusi, kebiasaan kebersihan mulut, dan faktor risiko sebelum memberi saran. Banyak orang menjadwalkan pemeriksaan rutin setiap enam bulan, tetapi sebagian pasien mungkin memerlukan jadwal yang berbeda.\n\nJangan menunggu sampai terasa sakit untuk memeriksakan gigi. Konsultasikan dengan dokter gigi bila gusi mudah berdarah, napas berbau, atau terlihat endapan keras di sekitar gigi.", 'read_minutes' => 4, 'is_published' => true, 'published_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Apa yang perlu disiapkan sebelum pasang behel?', 'slug' => 'persiapan-sebelum-pasang-behel', 'category' => 'Perawatan Gigi', 'summary' => 'Konsultasi dan pemeriksaan awal membantu menyusun rencana ortodonti yang sesuai kebutuhanmu.', 'content' => "Sebelum memulai perawatan behel, lakukan konsultasi dengan dokter gigi atau dokter gigi spesialis ortodonti. Pemeriksaan membantu dokter memahami posisi gigi, kondisi gusi, dan tujuan perawatan yang ingin dicapai.\n\nDokter dapat menyarankan foto rontgen, foto gigi, atau cetakan gigi untuk membantu menyusun rencana. Sampaikan riwayat kesehatan, obat yang sedang dikonsumsi, serta kebiasaan yang mungkin memengaruhi kesehatan gigi.\n\nSetelah behel dipasang, kebersihan gigi perlu dijaga dengan lebih teliti dan kunjungan kontrol dilakukan sesuai jadwal dokter. Tanyakan pilihan perawatan, perkiraan waktu, biaya, dan cara merawat behel saat konsultasi.", 'read_minutes' => 6, 'is_published' => true, 'published_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::create('article_page_settings', function (Blueprint $table) {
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
        Schema::dropIfExists('article_page_settings');
        Schema::dropIfExists('articles');
    }
};
