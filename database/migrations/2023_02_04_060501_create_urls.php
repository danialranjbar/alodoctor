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
        Schema::create('urls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('model_type_id')->constrained();
            $table->unsignedBigInteger('model_id');
            $table->unique(['model_type_id', 'model_id']);

            $table->string('url', 100)->unique();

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
        Schema::dropIfExists('urls');
        Schema::enableForeignKeyConstraints();
    }
};
