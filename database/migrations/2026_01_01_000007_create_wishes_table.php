<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_id')->constrained()->onDelete('cascade');
            $table->string('guest_name');
            $table->string('attendance'); // hadir, tidak_hadir, ragu
            $table->text('message');
            $table->timestamps();
        });

        Schema::table('wishes', function (Blueprint $table) {
            $table->index('wedding_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishes');
    }
};