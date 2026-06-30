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
        Schema::create('products', function (Blueprint $table) {
             $table->id();
            $table ->string('name');
            $table -> string('slug')->unique();
            $table -> foreignId('brand_id')->foreignId('brand_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();// xoas bands cua product thanh null
            $table -> decimal('price',10,2);
            $table ->string('img')->nullable();
            $table -> text('detail')-> nullable();
            $table -> string('status',20)->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
