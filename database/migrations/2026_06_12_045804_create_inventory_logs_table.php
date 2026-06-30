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
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();

            // product_id : bigint(20) unsigned (Khóa ngoại nối sang bảng products)
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->onDelete('cascade');

            // size_id : bigint(20) unsigned (Khóa ngoại nối sang bảng sizes)
            $table->foreignId('size_id')
                  ->constrained('sizes')
                  ->onDelete('cascade');

            // change_type : enum('import','export','order','cancel_order')
            $table->enum('change_type', ['import', 'export', 'order', 'cancel_order']);

            // quantity : int(11)
            $table->integer('quantity');

            // note : varchar(255)
            $table->string('note', 255)->nullable(); // Cho phép null nếu không có ghi chú nhập/xuất

            // created_by : bigint(20) unsigned (Khóa ngoại nối sang bảng users)
            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // created_at : timestamp (Chỉ lấy cột tạo, khớp 100% theo ảnh thiết kế)
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
    }
};
