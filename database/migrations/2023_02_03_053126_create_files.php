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
        Schema::create('files', function (Blueprint $table) {
            $table->id();

//            $table->foreignId('model_id')->constrained();

            /**
             * 1 public type
             * 2 private type
             */
            $table->foreignId('file_type_id')->constrained();

            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_mime');

            $table->string('key')->unique();

            $table->tinyInteger('is_temp')->default(1);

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
        Schema::dropIfExists('files');
        Schema::enableForeignKeyConstraints();
    }
};
