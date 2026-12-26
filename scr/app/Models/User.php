<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Cho phép nhập dữ liệu vào các cột này (đã thêm 'note')
    protected $fillable = [
        'name',
        'email',
        'password',
        'note', 
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // === KHAI BÁO MỐI QUAN HỆ ===

    // 1 User có nhiều Danh mục
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    // 1 User có nhiều Thu nhập
    public function incomes()
    {
        return $this->hasMany(Income::class);
    }

    // 1 User có nhiều Chi tiêu
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
