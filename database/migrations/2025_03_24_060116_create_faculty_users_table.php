<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacultyUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('faculty_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('faculty_id')->unique();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('first_login')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        
            $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('cascade');
        });        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('faculty_users');
    }
}
