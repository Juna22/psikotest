<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTskategoritestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ts_kategori_tests', function (Blueprint $table) {
            $table->id();
            $table->text('kat_nama');
            $table->integer('kat_times');
            $table->text('kat_desc')->nullable();
            $table->text('kat_tabel');
            $table->text('kat_tabel_jawab');
            $table->integer('kat_seq');
            $table->string('created_by', 30)->nullable();
            $table->string('updated_by', 30)->nullable();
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
        Schema::dropIfExists('ts_kategori_tests');
    }
}
