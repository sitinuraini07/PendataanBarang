<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('barangs', function (Blueprint $table) {
    $table->id(); // primary key standar Laravel
    $table->unsignedBigInteger('KategoriID')->nullable();
    $table->string('NamaBarang');
    $table->integer('Harga');
    $table->integer('Stok');
    $table->string('Foto')->nullable();
    $table->text('Deskripsi')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('barangs');
    }
}
