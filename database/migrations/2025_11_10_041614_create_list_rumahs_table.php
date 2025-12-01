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
        Schema::create('list_rumahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_rumah');
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
            $table->text('detail_rumah');
            $table->integer('harga_rumah');
            $table->string('link_maps');
            $table->integer('jml_kamar');
            $table->integer('jml_km');
            $table->integer('luas');
            $table->integer('park_area');
            $table->string('img');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('list_rumahs');
    }
};
