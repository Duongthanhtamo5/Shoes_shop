<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model {
    use HasFactory;

    // Mapping sang tên bảng chitiethoadon hiện tại trong DB
    protected $table = 'order_items';

    protected $fillable = ['order_id', 'product_id', 'size_id', 'quantity', 'price'];
}
