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
        Schema::table('order', function (Blueprint $table) {
            $table-> text('note')->nullable();
            $table->foreignId('created_by')
          ->nullable() // Cho phép null đề phòng dữ liệu hệ thống tự sinh
          ->constrained('users') // Khai báo khóa ngoại nối tới bảng users
          ->onDelete('set null'); // Nếu user bị xóa, cột này tự về NULL chứ không xóa mất sản phẩm

    // Cột lưu ID người sửa cuối cùng
    $table->foreignId('updated_by')
          ->nullable()
          ->constrained('users')
          ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order', function (Blueprint $table) {
            //
        });
    }
};
