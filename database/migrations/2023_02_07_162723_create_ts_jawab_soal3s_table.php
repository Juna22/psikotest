<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTsJawabSoal3sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ts_jawab_soal3s', function (Blueprint $table) {
            $table->id();
            $table->integer('id_detail');
            $table->text('kunci_jawaban1')->nullable();
            $table->text('kunci_jawaban2')->nullable();
            $table->text('jawaban1')->nullable();
            $table->text('jawaban2')->nullable();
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
        Schema::dropIfExists('ts_jawab_soal3s');
    }
}
