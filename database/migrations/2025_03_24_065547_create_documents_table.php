<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->unsignedBigInteger('faculty_id')->nullable();
            $table->unsignedBigInteger('term_id')->nullable();
            
            // Document details
            $table->enum('submission_type', ['individual', 'group'])->default('individual');
            $table->string('service_type')->nullable();
            $table->string('title');
            $table->string('clients')->nullable();
            $table->date('date');
            $table->string('role')->nullable();
            $table->string('college_submitted')->nullable();
            $table->integer('student')->nullable();
            $table->integer('points')->nullable();

            // Attachments stored as JSON arrays
            $table->json('sdgs')->nullable();
            $table->json('proposal')->nullable();
            $table->json('order')->nullable();
            $table->json('special_order')->nullable();
            $table->json('invitation_letter')->nullable();
            $table->json('attendance_monitoring')->nullable();
            $table->json('certificate_attendance')->nullable();
            $table->json('training_evaluation')->nullable();
            $table->json('client_satisfaction')->nullable();
            $table->json('impact_assessment')->nullable();
            $table->json('needs_assessment')->nullable();

            $table->string('status')->default('pending');
            $table->string('comments')->nullable();

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('set null');
            $table->foreign('term_id')->references('id')->on('terms')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documents');
    }
}
