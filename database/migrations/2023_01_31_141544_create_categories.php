<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('icon');
            $table->foreign('icon')->on('files')->references('id');
            $table->unsignedBigInteger('picture');
            $table->foreign('picture')->on('files')->references('id');

            /**
             * active 1
             * inactive 2
             * pending 3
             * reject 4
             */
            $table->foreignId('status_id')->default(1)->constrained();

            $table->string('name');

            $table->string('color_code', 7);


            $table->integer('question_count')->default(0);

//            $table->foreignId('url_id')->constrained();


            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('categories');
        Schema::enableForeignKeyConstraints();

    }
};
