<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cvs', function (Blueprint $table) {
            $table->id();
            $table->json('personal_info')->nullable();
            $table->text('about_me')->nullable();
            $table->json('work_experiences')->nullable();
            $table->json('educations')->nullable();
            $table->json('organizations')->nullable();
            $table->json('skills')->nullable();
            $table->json('achievements')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cvs');
    }
};