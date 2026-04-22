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
            Schema::create('legalities', function (Blueprint $table) {
                $table->id(); // PRIMARY KEY

                // FOREIGN KEY ke businesses (1:1)
                $table->foreignId('business_id')
                    ->unique()
                    ->constrained('businesses')
                    ->onDelete('cascade');

                $table->string('no_nib')->nullable();
                $table->string('kbli')->nullable();
                $table->text('link_doc')->nullable();

                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legalities');
    }
};
