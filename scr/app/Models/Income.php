<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    protected $fillable = [
        'amount', 
        'description', 
        'date', 
        'user_id', 
        'category_id', 
        'note'
    ];

    // Thu nhập thuộc về 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Thu nhập thuộc về 1 Danh mục
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}