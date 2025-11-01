<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exam_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_date_id')->constrained('exam_dates')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->string('status')->default('registered'); // optional
            $table->timestamps();

            $table->unique(['exam_date_id', 'student_id']); // prevent duplicate bookings
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_student');
    }
};
