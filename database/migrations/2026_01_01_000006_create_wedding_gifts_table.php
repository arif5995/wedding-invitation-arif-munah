<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_id')->constrained()->onDelete('cascade');
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('account_holder');
            $table->string('type')->default('bank'); // bank, dana, ovo, gopay
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('wedding_gifts', function (Blueprint $table) {
            $table->index('wedding_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_gifts');
    }
};