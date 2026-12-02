<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            $table->string('company_name', 180)->default('TooSmile Dental Clinic');
            $table->text('address')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email', 180)->nullable();
            $table->string('business_hours', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            $table->dropColumn(['company_name', 'address', 'phone', 'email', 'business_hours']);
        });
    }
};
