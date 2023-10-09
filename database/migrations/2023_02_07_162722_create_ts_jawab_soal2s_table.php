<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTsJawabSoal2sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ts_jawab_soal2s', function (Blueprint $table) {
            $table->id();
            $table->integer('id_detail');
            $table->string('kunci_jawaban', 1)->nullable();
            $table->string('jawaban', 1)->nullable();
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
        Schema::dropIfExists('ts_jawab_soal2s');
    }
}
