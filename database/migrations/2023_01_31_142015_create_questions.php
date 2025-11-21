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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            $table->string('code', 10)->unique();

            $table->foreignId('user_id')->constrained();
            $table->bigInteger('doctor_id')->nullable();
            $table->foreignId('category_id')->constrained();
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


            $table->integer('visit_count')->default(0);
            $table->integer('like_count')->default(0);
            $table->integer('dislike_count')->default(0);


            /**
             * patient answered 0
             * doctor answered 1
             */
            $table->tinyInteger('is_answered')->default(0);

            $table->tinyInteger('age')->nullable();
            $table->mediumInteger('height')->nullable();
            $table->mediumInteger('weight')->nullable();
            $table->mediumInteger('gender')->nullable();

            $table->text('sickness_history')->nullable();
            $table->text('drugs_got')->nullable();

            /**
             * public 1
             * private 2
             */
            $table->foreignId('question_type_id')->constrained();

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
        Schema::dropIfExists('questions');
        Schema::enableForeignKeyConstraints();
    }
};
