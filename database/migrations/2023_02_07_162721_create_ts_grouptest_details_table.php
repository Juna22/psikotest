<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTsGroupTestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ts_grouptest_details', function (Blueprint $table) {
            $table->id();
            $table->string('gtd_kode', 3);
            $table->integer('gtd_kat');
            $table->integer('gtd_times');
            $table->integer('gtd_seq');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ts_grouptest_details');
    }
}