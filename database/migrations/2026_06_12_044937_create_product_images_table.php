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
        Schema::create('product_images', function (Blueprint $table) {
            
            // id : bigint(20) unsigned
            $table->id();

            // product_id : bigint(20) unsigned
            // Khóa ngoại liên kết với cột id của bảng products
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->onDelete('cascade'); // Nếu đôi giày bị xóa, toàn bộ ảnh của đôi giày đó sẽ tự động bị xóa theo

            // image_path : varchar(255)
            $table->string('image_path', 255);

            // created_at & updated_at : timestamp
            $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
