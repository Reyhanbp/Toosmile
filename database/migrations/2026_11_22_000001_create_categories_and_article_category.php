<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('slug', 140)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('article_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['article_id', 'category_id']);
        });

        $now = now();
        DB::table('categories')->insert([
            ['name' => 'Tips Kesehatan', 'slug' => 'tips-kesehatan', 'description' => null, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Perawatan Gigi', 'slug' => 'perawatan-gigi', 'description' => null, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $categoryIds = DB::table('categories')->pluck('id', 'name');
        foreach (DB::table('articles')->select('id', 'category')->get() as $article) {
            if (isset($categoryIds[$article->category])) {
                DB::table('article_category')->insert([
                    'article_id' => $article->id,
                    'category_id' => $categoryIds[$article->category],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('article_category');
        Schema::dropIfExists('categories');
    }
};
