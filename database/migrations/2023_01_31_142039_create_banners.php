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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();

            $table->foreignId('file_id')->constrained();
            /**
             * active 1
             * inactive 2
             * pending 3
             * reject 4
             */
            $table->foreignId('status_id')->default(3)->constrained();

            $table->string('link');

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
        Schema::dropIfExists('banners');
        Schema::enableForeignKeyConstraints();

    }
};
