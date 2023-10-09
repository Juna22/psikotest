<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('parent_id');
            $table->string('icon_menu', 100)->nullable();
            $table->string('menu', 100);
            $table->string('link_menu', 100)->nullable();
            $table->char('status', 1);
            $table->integer('ordering');
            $table->text('instruction')->nullable();
            $table->string('created_by', 30)->nullable();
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
        Schema::dropIfExists('menus');
    }
}