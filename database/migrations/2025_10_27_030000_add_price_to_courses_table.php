<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (! Schema::hasColumn('courses', 'price')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->decimal('price', 10, 2)->default(0)->after('title');
            });
        }
    }

    public function down() {
        if (Schema::hasColumn('courses', 'price')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropColumn('price');
            });
        }
    }
};
