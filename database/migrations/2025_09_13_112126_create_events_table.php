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
        Schema::create('kategori_volunteer', function (Blueprint $table) {
            $table->id('kategori_id');
            $table->string('nama_kategori', 100);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id('event_id');
            $table->string('nama_event');
            $table->text('deskripsi')->nullable();
            $table->string('lokasi', 150)->nullable();
            $table->date('tanggal')->nullable();
            $table->integer('kuota')->nullable();
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();

            $table->foreign('kategori_id')->references('kategori_id')->on('kategori_volunteer')->onDelete('set null');
            $table->foreign('created_by')->references('user_id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
        Schema::dropIfExists('kategori_volunteer');
    }
};
