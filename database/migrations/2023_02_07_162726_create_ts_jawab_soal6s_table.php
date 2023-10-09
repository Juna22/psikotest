<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTsJawabSoal6sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ts_jawab_soal6s', function (Blueprint $table) {
            $table->id();
            $table->integer('id_detail');
            $table->integer('id_soal');
            $table->text('jawaban_p');
            $table->text('jawaban_k');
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
        Schema::dropIfExists('ts_jawab_soal6s');
    }
}