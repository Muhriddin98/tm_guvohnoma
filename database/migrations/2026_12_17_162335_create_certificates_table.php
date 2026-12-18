<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_number', 3)->unique();
            $table->string('full_name');
            $table->unsignedSmallInteger('training_hours');
            $table->string('categories');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('exam_date');
            $table->string('meeting_number', 50);
            $table->unsignedTinyInteger('grade_yhhq');
            $table->unsignedTinyInteger('grade_theory_practice');
            $table->unsignedTinyInteger('grade_machine_control');
            $table->date('issue_date');
            $table->string('commission_head_name');
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
