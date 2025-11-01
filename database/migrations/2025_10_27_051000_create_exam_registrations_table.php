<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('exam_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_date_id')->constrained('exam_dates')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['registered','cancelled','attended'])->default('registered');
            $table->timestamps();

            $table->unique(['exam_date_id', 'student_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('exam_registrations');
    }
};
