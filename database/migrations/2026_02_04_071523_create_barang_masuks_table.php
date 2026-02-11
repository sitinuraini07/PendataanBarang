<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangMasuksTable extends Migration
{
    public function up()
    {
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id();

            // FK BARANG
            $table->unsignedBigInteger('barang_id');

            // FK SUPPLIER (BOLEH NULL)
            $table->unsignedBigInteger('supplier_id')->nullable();

            $table->integer('jumlah');
            $table->date('tanggal_masuk');
            $table->timestamps();

            // RELASI KE BARANG
            $table->foreign('barang_id')
                ->references('id')
                ->on('barangs')
                ->onDelete('cascade');

            // RELASI KE SUPPLIER
            $table->foreign('supplier_id')
                ->references('SupplierID')
                ->on('suppliers')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('barang_masuks');
    }
}
