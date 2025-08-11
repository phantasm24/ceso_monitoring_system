<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacultiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('faculty_id')->unique();
            $table->string('phone_number');
            $table->string('department');
            $table->string('college');
            $table->string('age');
            $table->string('sex');
            $table->string('service_years');
            $table->string('academic_rank');
            $table->timestamps();
        
            $table->index(['faculty_id', 'last_name']);
        });        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('faculties');
    }
}
