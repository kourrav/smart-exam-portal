<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (! Schema::hasTable('purchases')) {
            Schema::create('purchases', function (Blueprint $table) {
                $table->id();
                $table->string('order_no')->unique();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->decimal('amount', 10, 2);
                $table->string('currency', 10)->default('USD');
                $table->string('payment_method')->nullable(); // dummy|stripe|paypal
                $table->string('payment_id')->nullable();
                $table->enum('status', ['pending','paid','failed','refunded'])->default('pending');
                $table->json('payment_meta')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down() {
        Schema::dropIfExists('purchases');
    }
};
