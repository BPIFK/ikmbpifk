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
    Schema::create('businesses', function (Blueprint $table) {
        $table->id(); // PRIMARY KEY

        // FOREIGN KEY ke users (1:1)
        $table->foreignId('user_id')
            ->unique()
            ->constrained('users')
            ->onDelete('cascade');

        $table->string('nama_usaha');
        $table->string('nama_badan_usaha')->nullable();

        $table->enum('kategori_usaha', ['Fesyen', 'Kriya']);

        $table->year('mulai_usaha')->nullable();
        $table->integer('lama_usaha')->nullable();

        $table->text('alamat_usaha')->nullable();
        $table->string('jenis_produk')->nullable();

        $table->text('link_foto_produk')->nullable();
        $table->text('link_logo')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
