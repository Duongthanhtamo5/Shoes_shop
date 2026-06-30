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
        Schema::table('users', function (Blueprint $table) {
            // 🔥 THÊM CỘT PHONE: Kiểu varchar(20), cho phép trống (nullable)
            // và xếp ngay sau cột email cho gọn gàng trong DB
            $table->string('phone', 20)->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nếu rollback thì xóa cột phone đi
            $table->dropColumn('phone');
        });
    }
};
