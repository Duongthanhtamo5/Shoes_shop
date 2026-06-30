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
    Schema::create('carts', function (Blueprint $table) {
        $table->id();
        // 1. Liên kết với tài khoản người dùng (nullable để khách chưa đăng nhập vẫn mua được)
        $table->unsignedBigInteger('user_id')->nullable();

        // 2. Lưu mã định danh phiên nếu là khách vãng lai chưa đăng nhập
        $table->string('session_id')->nullable();

        // 3. Khóa ngoại liên kết trực tiếp tới sản phẩm và kích cỡ chọn mua
        $table->unsignedBigInteger('product_id');
        $table->unsignedBigInteger('size_id');

        // 4. Số lượng đôi giày muốn mua
        $table->integer('quantity')->default(1);
        $table->timestamps();

        // Ràng buộc khóa ngoại đồng bộ với sơ đồ hiện tại của bạn
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        $table->foreign('size_id')->references('id')->on('sizes')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
