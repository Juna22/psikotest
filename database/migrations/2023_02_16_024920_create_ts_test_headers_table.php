<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTsTestHeadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ts_test_headers', function (Blueprint $table) {
            $table->id();
            $table->string('no_ktp');
            $table->string('lvl_kode', 2);
            $table->string('group_kode', 3);
            $table->timestamp('tgl_mulai');
            $table->timestamp('tgl_selesai');
            $table->text('keterangan')->nullable();
            $table->text('kode_batch')->nullable();
            $table->string('finish', 1)->nullable();
            $table->timestamp('finish_date')->nullable();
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
        Schema::dropIfExists('ts_test_headers');
    }
}