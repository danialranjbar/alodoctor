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
        Schema::create('answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')->constrained();
            /**
             * active 1
             * inactive 2
             * pending 3
             * reject 4
             *
             * 3 => 4
             * 3 => 1
             */
            $table->foreignId('status_id')->default(3)->constrained();

            /**
             * patient 1
             * doctor 2
             */
            $table->foreignId('answer_type_id')->constrained();
            $table->foreignId('user_id')->constrained();

            $table->text('answer');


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
        Schema::dropIfExists('answers');
    }
};
