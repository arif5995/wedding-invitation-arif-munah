<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weddings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('groom_name');
            $table->string('bride_name');
            $table->text('groom_parents')->nullable();
            $table->text('bride_parents')->nullable();
            $table->date('wedding_date');
            $table->string('cover_image')->nullable();
            $table->string('hero_image')->nullable();
            $table->text('description')->nullable();
            $table->string('music_url')->nullable();
            $table->timestamps();
        });

        Schema::table('weddings', function (Blueprint $table) {
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weddings');
    }
};