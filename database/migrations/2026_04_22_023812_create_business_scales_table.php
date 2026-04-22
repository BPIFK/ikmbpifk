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
        Schema::create('business_scales', function (Blueprint $table) {
            $table->id(); // PRIMARY KEY

            // FOREIGN KEY ke businesses (1:N)
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->onDelete('cascade');

            $table->year('tahun_data_usaha');

            $table->bigInteger('omset')->nullable();
            $table->bigInteger('modal')->nullable();

            $table->string('sumber_modal')->nullable();
            $table->string('jenis_produksi')->nullable();
            $table->string('kapasitas')->nullable();

            $table->integer('jumlah_karyawan_tetap')->nullable();
            $table->integer('jumlah_karyawan_kontrak')->nullable();

            $table->string('chanel')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_scales');
    }
};
