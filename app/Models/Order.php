<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    use HasFactory;

    protected $table = 'order';

    // BẮT BUỘC phải thêm đầy đủ các trường này vào đây:
    protected $fillable = [
        'user_id',
        'name_guest',
        'phone_number',
        'address',
        'total_amount',
        'payment_method',
        'status',
        'note',
        'created_by',
        'updated_by'
    ];

    public function details() {
        return $this->hasMany(OrderDetail::class, 'order_id', 'id');
    }
}
