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
        Schema::create('socials', function (Blueprint $table) {
            $table->id(); // PRIMARY KEY

            // FOREIGN KEY ke businesses (1:1)
            $table->foreignId('business_id')
                ->unique()
                ->constrained('businesses')
                ->onDelete('cascade');

            $table->text('link_ig')->nullable();
            $table->text('link_tiktok')->nullable();
            $table->text('link_shopee')->nullable();
            $table->text('link_tokopedia')->nullable();
            $table->text('website')->nullable();
            $table->text('another_social_media')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('socials');
    }
};
