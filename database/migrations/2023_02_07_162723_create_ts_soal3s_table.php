<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTssoal3sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ts_soal3s', function (Blueprint $table) {
            $table->id();
            $table->text('deret_1');
            $table->text('deret_2');
            $table->text('deret_3');
            $table->text('deret_4');
            $table->text('deret_5');
            $table->text('deret_6');
            $table->text('kunci_jawaban1')->nullable();
            $table->text('kunci_jawaban2')->nullable();
            $table->string('is_question', 1)->nullable();
            $table->string('is_active', 1)->nullable();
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
        Schema::dropIfExists('ts_soal3s');
    }
}
