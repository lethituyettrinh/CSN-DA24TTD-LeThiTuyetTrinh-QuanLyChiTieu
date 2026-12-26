<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Khai báo các cột được phép nhập dữ liệu
    protected $fillable = [
        'name', 
        'type', 
        'user_id', 
        'note'
    ];

    // Danh mục này thuộc về 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}