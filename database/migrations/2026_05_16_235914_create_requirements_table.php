<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('requirements', function (Blueprint $table) {
            $table->id();
            $table->string('photo_identification', 255)->nullable();
            $table->string('parents_identification_photo', 255)->nullable();
            $table->string('document_size_photo', 255)->nullable();
            $table->string('health_photo', 255)->nullable();
            $table->string('vaccination_copy', 255)->nullable();
            $table->string('sisben_score', 255)->nullable();
            $table->string('simat_release', 255)->nullable();
            $table->string('growth_development_card', 255)->nullable();
            $table->string('conduct_certificate', 255)->nullable();
            $table->string('previous_study_certificate', 255)->nullable();
            $table->unsignedBigInteger('enrollment_id')->nullable();
            $table->foreign('enrollment_id')
                ->references('id')
                ->on('enrollments')
                ->onDelete('cascade')
                ->onUpdate('cascade');   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requirements');
    }
};
