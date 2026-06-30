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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // name : varchar(150)
            $table->string('name', 150);

            // slug : varchar(180) - Thường danh mục nên để unique để không trùng link
            $table->string('slug', 180)->unique();

            // parent_id : bigint(20) unsigned
            // Dùng để làm danh mục đa cấp (Ví dụ: Giày Nam -> Giày Thể Thao Nam)
            $table->foreignId('parent_id')
                  ->nullable() // nullable vì danh mục cha lớn nhất sẽ không có parent_id
                  ->constrained('categories') // Nối ngược lại chính bảng categories
                  ->onDelete('cascade'); // Nếu xóa danh mục cha, các danh mục con sẽ bị xóa theo (hoặc đổi thành 'set null' tùy bạn)

            // created_by : bigint(20) unsigned
            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // updated_by : bigint(20) unsigned
            $table->foreignId('updated_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // created_at & updated_at : timestamp
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
