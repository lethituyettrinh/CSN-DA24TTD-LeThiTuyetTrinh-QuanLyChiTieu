<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Xử lý hành động Đăng nhập
    public function login(Request $request)
    {
        // Validate: Kiểm tra xem người dùng có nhập đủ thông tin không
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Auth::attempt: Thử đăng nhập với email/pass đó
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Bảo mật session

            // Đăng nhập thành công -> Chuyển hướng về trang chủ
            return redirect()->intended('/')->with('success', 'Đăng nhập thành công!');
        }

        // Đăng nhập thất bại -> Quay lại trang login và báo lỗi
        return back()->with('error', 'Email hoặc mật khẩu không chính xác.')->onlyInput('email');
    }

    // 2. Xử lý Đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Bạn đã đăng xuất thành công.');
    }


    // 3. Xử lý Đăng ký (Thêm mới)
    public function register(Request $request)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', // Email không được trùng
            'password' => 'required|string|min:6|confirmed', // Mật khẩu phải khớp với nhập lại
        ], [
            'email.unique' => 'Email này đã được đăng ký.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.'
        ]);

        // 2. Tạo người dùng mới trong CSDL
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Mã hóa mật khẩu
            'note' => 'Thành viên mới',
        ]);
        // --- ĐOẠN CODE MỚI THÊM: TẠO DANH MỤC MẪU ---
        $defaultCategories = [
            // Danh mục Thu (type = 1)
            ['name' => 'Lương cứng', 'type' => 1],
            ['name' => 'Lương thử việc', 'type' => 1],
            ['name' => 'Thưởng', 'type' => 1],
            ['name' => 'Làm thêm', 'type' => 1],
            ['name' => 'Freelance', 'type' => 1],
            ['name' => 'Kinh doanh', 'type' => 1],
            ['name' => 'Bán hàng', 'type' => 1],
            ['name' => 'Hoa hồng', 'type' => 1],
            ['name' => 'Đầu tư', 'type' => 1],
            ['name' => 'Cổ tức', 'type' => 1],
            ['name' => 'Lãi tiết kiệm', 'type' => 1],
            ['name' => 'Cho thuê tài sản', 'type' => 1],
            ['name' => 'Trợ cấp', 'type' => 1],
            ['name' => 'Quà tặng', 'type' => 1],
            ['name' => 'Hoàn tiền', 'type' => 1],
            ['name' => 'Thu nhập khác', 'type' => 1],
            
            // Danh mục Chi (type = 0)
            ['name' => 'Ăn uống', 'type' => 0],
            ['name' => 'Đi lại (Xăng xe)', 'type' => 0],
            ['name' => 'Tiền nhà/Điện nước', 'type' => 0],
            ['name' => 'Mua sắm', 'type' => 0],
            ['name' => 'Giải trí', 'type' => 0],
        ];

        foreach ($defaultCategories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'type' => $cat['type'],
                'user_id' => $user->id, // Gắn danh mục này cho User vừa tạo
                'note' => 'Danh mục mặc định'
            ]);
        }
        // -----------------------------------------------
        // 3. Đăng nhập luôn cho họ
        Auth::login($user);

        // 4. Chuyển hướng về trang chủ
        return redirect('/')->with('success', 'Đăng ký tài khoản thành công!');
    }
}
