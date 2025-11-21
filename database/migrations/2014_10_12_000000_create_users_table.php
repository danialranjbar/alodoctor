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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            /**
             * active 1
             * inactive 2
             * pending 3
             * reject 4
             */
            $table->foreignId('status_id')->default(3)->constrained();

            /**
             * Doctor => 1
             * Patient => 2
             */
            $table->foreignId('user_type_id')->default(2)->constrained();
            $table->string('full_name');

            $table->string('title')->nullable();

            $table->string('mobile')->unique();
            $table->timestamp('mobile_verified_at')->nullable();
            $table->string('otp', 100)->nullable()->default(null);

            $table->unsignedBigInteger('image')->nullable();
            $table->foreign('image')->on('files')->references('id');

            $table->date('birthday')->nullable();
            /**
             *  1 => male
             *  0 => female
             */
            $table->tinyInteger('gender')->nullable();
            $table->string('province',50)->nullable();
            $table->string('city', 50)->nullable();

            $table->rememberToken();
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
        Schema::dropIfExists('users');
        Schema::enableForeignKeyConstraints();

    }
};
