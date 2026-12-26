<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo tài khoản Admin để đăng nhập
        $user = User::create([
            'name' => 'Lê Thị Tuyết Trinh',
            'email' => 'lethituyettrinh100305@gmail.com',
            'password' => Hash::make('123456'), // Mật khẩu là 123456
            'note' => 'Tài khoản quản trị viên',
        ]);

        // 2. Tạo Danh mục Thu nhập (Type = 1)
        $cat_luong = Category::create(['name' => 'Lương tháng', 'type' => 1, 'user_id' => $user->id, 'note' => 'Nguồn thu chính']);
        $cat_thuong = Category::create(['name' => 'Tiền thưởng', 'type' => 1, 'user_id' => $user->id]);

        // 3. Tạo Danh mục Chi tiêu (Type = 0)
        $cat_an = Category::create(['name' => 'Ăn uống', 'type' => 0, 'user_id' => $user->id]);
        $cat_xe = Category::create(['name' => 'Xăng xe', 'type' => 0, 'user_id' => $user->id]);
        $cat_nha = Category::create(['name' => 'Tiền nhà', 'type' => 0, 'user_id' => $user->id]);

        // 4. Tạo dữ liệu mẫu Thu nhập
        Income::create([
            'amount' => 15000000, // 15 triệu
            'description' => 'Nhận lương tháng 11',
            'date' => '2025-11-05',
            'user_id' => $user->id,
            'category_id' => $cat_luong->id,
            'note' => 'Đã nhận qua VCB'
        ]);

        // 5. Tạo dữ liệu mẫu Chi tiêu
        Expense::create([
            'amount' => 50000,
            'description' => 'Ăn sáng bánh mì chảo',
            'date' => '2025-11-20',
            'user_id' => $user->id,
            'category_id' => $cat_an->id,
        ]);
        
        Expense::create([
            'amount' => 80000,
            'description' => 'Đổ xăng đầy bình',
            'date' => '2025-11-21',
            'user_id' => $user->id,
            'category_id' => $cat_xe->id,
        ]);
    }
}
