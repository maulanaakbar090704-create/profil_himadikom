<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aspirations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->string('study_program')->default('Manajemen Informatika');
            $table->string('category')->default('Umum');
            $table->text('message');
            $table->string('status')->default('Diterima'); // Diterima, Sedang Ditinjau, Ditindaklanjuti
            $table->unsignedInteger('likes_count')->default(0);
            $table->text('response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirations');
    }
};
