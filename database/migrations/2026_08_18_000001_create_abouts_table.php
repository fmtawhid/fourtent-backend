<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->longText('description')->nullable();
            $table->string('image')->nullable();
            $table->string('subtitle1')->nullable();
            $table->string('title1')->nullable();
            $table->longText('description1')->nullable();
            $table->string('image_one')->nullable();
            $table->string('subtitle2')->nullable();
            $table->string('title2')->nullable();
            $table->longText('description2')->nullable();
            $table->string('counter1')->nullable();
            $table->string('counter2')->nullable();
            $table->string('counter3')->nullable();
            $table->string('counter4')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
