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
        //tabel kategori
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori');
            $table->timestamps();
        });

        //tabel status
        Schema::create('status', function (Blueprint $table){
            $table->id('id_status');
            $table->string('nama_status');
            $table->timestamps();
        });

        //tabel produk
        Schema::create('produk', function(Blueprint $table){
            $table->id('id_produk');
            $table->string ('nama_produk');
            $table->integer('harga');
            //FK
            $table->foreignId('kategori_id')->constrained('kategori', 'id_kategori');
            $table->foreignId('status_id')->constrained('status', 'id_status');
            $table->timestamps();

        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('structure_tables');
    }
};
