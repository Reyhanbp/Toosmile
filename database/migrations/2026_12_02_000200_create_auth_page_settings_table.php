<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auth_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('login_brand_name', 180);
            $table->string('login_eyebrow', 180);
            $table->string('login_heading', 255);
            $table->text('login_description');
            $table->string('login_footer', 255);
            $table->string('panel_badge', 180);
            $table->string('panel_heading', 255);
            $table->text('panel_description');
            $table->string('logo_path')->nullable();
            $table->string('logout_title', 180);
            $table->text('logout_message');
            $table->string('logout_redirect', 20)->default('home');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_page_settings');
    }
};
