<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;   // Nhớ import Model Income
use App\Models\Category; // Nhớ import Model Category
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class IncomeController extends Controller
{
    public function index(Request $request) {
        $userId = Auth::id();
        
        // 1. Khởi tạo query
        $query = Income::where('user_id', $userId);

        // 2. Xử lý Bộ lọc (Nếu người dùng chọn)
        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Lấy dữ liệu & Tính tổng
        // Clone query để tính tổng trước khi phân trang
        $totalAmount = $query->sum('amount'); 
        
        $incomes = $query->with('category')
                         ->orderByDesc('created_at')
                         ->orderByDesc('date')
                         ->orderByDesc('id')
                         ->paginate(10) // Phân trang 10 dòng
                         ->withQueryString(); // Giữ lại bộ lọc khi bấm sang trang 2

        // 4. Lấy danh mục để hiện trong ô select
        $categories = Category::where('user_id', $userId)->where('type', 1)->get();

        return view('incomes.index', compact('incomes', 'categories', 'totalAmount'));
    }

    public function export(Request $request)
    {
        $query = Income::where('user_id', Auth::id())->with('category');
        if ($request->filled('month')) $query->whereMonth('date', $request->month);
        if ($request->filled('year')) $query->whereYear('date', $request->year);
        if ($request->filled('category_id')) $query->where('category_id', $request->category_id);
        $incomes = $query->orderByDesc('created_at')
                         ->orderByDesc('date')
                         ->orderByDesc('id')
                         ->get();

        return response()->streamDownload(function () use ($incomes) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Ngày giao dịch', 'Thời gian thêm', 'Danh mục', 'Diễn giải', 'Số tiền (VND)']);
            foreach ($incomes as $income) {
                fputcsv($output, [
                    date('d/m/Y', strtotime($income->date)),
                    $income->created_at ? date('d/m/Y H:i', strtotime($income->created_at)) : '',
                    $income->category->name ?? 'Không danh mục',
                    $income->description,
                    $income->amount,
                ]);
            }
            fclose($output);
        }, 'thu-nhap-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // 2. Hiển thị Form thêm mới (Lấy danh mục từ DB để hiện ra select box)
    public function create() {
        foreach ([
            'Lương cứng',
            'Lương thử việc',
            'Thưởng',
            'Làm thêm',
            'Freelance',
            'Kinh doanh',
            'Bán hàng',
            'Hoa hồng',
            'Đầu tư',
            'Cổ tức',
            'Lãi tiết kiệm',
            'Cho thuê tài sản',
            'Trợ cấp',
            'Quà tặng',
            'Hoàn tiền',
            'Thu nhập khác',
        ] as $name) {
            Category::firstOrCreate(
                ['user_id' => Auth::id(), 'type' => 1, 'name' => $name],
                ['note' => 'Danh mục mặc định']
            );
        }

        // Lấy danh mục loại "Thu nhập" (type=1) của người dùng hiện tại
        $categories = Category::where('user_id', Auth::id())
                              ->where('type', 1)
                              ->get();
                              
        return view('incomes.create', compact('categories'));
    }

    // 3. Xử lý Lưu dữ liệu vào Database
    public function store(Request $request) {
        // Validate dữ liệu
        // $request->validate([
        //     'amount' => 'required|numeric|min:1000', // Số tiền bắt buộc, phải là số
        //     'date' => 'required|date',
        //     'category_id' => 'required|exists:categories,id', // Phải chọn danh mục có thật
        // ]);

        // Định nghĩa thông báo lỗi Tiếng Việt
        $messages = [
            'amount.required' => 'Vui lòng nhập số tiền.',
            'amount.numeric' => 'Số tiền phải là một con số.',
            'amount.min' => 'Số tiền phải lớn hơn 0 (Tối thiểu 1,000đ.)', // <--- Đây là dòng báo lỗi bạn cần
            'date.required' => 'Vui lòng chọn ngày tháng.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
        ];

        $request->validate([
            'amount' => 'required|numeric|min:1000', // min:1000 đã bao gồm việc chặn số 0 và số âm
            'date' => 'required|date',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', Auth::id())->where('type', 1)),
            ],
        ], $messages); // <--- Nhớ truyền biến $messages vào đây

        // Lưu vào DB
        Income::create([
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(), // Tự động lấy ID người đang đăng nhập
            'note' => '', // Tạm thời để trống hoặc lấy từ form nếu có
        ]);

        // Lưu xong thì quay về trang danh sách và báo thành công
        return redirect('/incomes')->with('success', 'Đã thêm khoản thu thành công!');
    }

    // 4. Hiển thị Form Sửa
    public function edit($id) {
        // Tìm khoản thu theo ID và phải đúng là của người đang đăng nhập (Bảo mật)
        $income = Income::where('user_id', Auth::id())->findOrFail($id);
        
        // Lấy danh mục để hiển thị ra dropdown
        $categories = Category::where('user_id', Auth::id())->where('type', 1)->get();

        return view('incomes.edit', compact('income', 'categories'));
    }

    // 5. Xử lý Cập nhật (Update)
    public function update(Request $request, $id) {
        // $request->validate([
        //     'amount' => 'required|numeric|min:1000',
        //     'date' => 'required|date',
        //     'category_id' => 'required|exists:categories,id',
        // ]);
        // Định nghĩa thông báo lỗi Tiếng Việt
        $messages = [
            'amount.required' => 'Vui lòng nhập số tiền.',
            'amount.numeric' => 'Số tiền phải là một con số.',
            'amount.min' => 'Số tiền phải lớn hơn 0 (Tối thiểu 1,000đ)', // <--- Đây là dòng báo lỗi bạn cần
            'date.required' => 'Vui lòng chọn ngày tháng.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
        ];

        $request->validate([
            'amount' => 'required|numeric|min:1000', // min:1000 đã bao gồm việc chặn số 0 và số âm
            'date' => 'required|date',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', Auth::id())->where('type', 1)),
            ],
        ], $messages); // <--- Nhớ truyền biến $messages vào đây

        $income = Income::where('user_id', Auth::id())->findOrFail($id);

        $income->update([
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
            'category_id' => $request->category_id,
        ]);

        return redirect('/incomes')->with('success', 'Đã cập nhật thành công!');
    }

    // 6. Xử lý Xóa (Delete)
    public function destroy($id) {
        $income = Income::where('user_id', Auth::id())->findOrFail($id);
        $income->delete();

        return redirect('/incomes')->with('success', 'Đã xóa khoản thu thành công!');
    }
}
