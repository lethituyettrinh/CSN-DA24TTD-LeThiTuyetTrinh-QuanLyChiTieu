<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    // 1. Xem danh sách (Đã nâng cấp bộ lọc và phân trang)
    public function index(Request $request) {
        $userId = Auth::id();
        
        // Khởi tạo query
        $query = Expense::where('user_id', $userId);

        // Xử lý Bộ lọc
        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Tính tổng tiền (theo bộ lọc hiện tại)
        $totalAmount = $query->sum('amount'); 
        
        // Lấy dữ liệu phân trang
        $expenses = $query->with('category')
                          ->orderBy('date', 'desc')
                          ->paginate(10)
                          ->withQueryString();

        // Lấy danh mục CHI TIÊU (type = 0) để hiện trong ô select lọc
        $categories = Category::where('user_id', $userId)->where('type', 0)->get();

        return view('expenses.index', compact('expenses', 'categories', 'totalAmount'));
    }

    public function export(Request $request)
    {
        $query = Expense::where('user_id', Auth::id())->with('category');
        if ($request->filled('month')) $query->whereMonth('date', $request->month);
        if ($request->filled('year')) $query->whereYear('date', $request->year);
        if ($request->filled('category_id')) $query->where('category_id', $request->category_id);
        $expenses = $query->orderByDesc('date')->get();

        return response()->streamDownload(function () use ($expenses) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Ngày giao dịch', 'Thời gian thêm', 'Danh mục', 'Diễn giải', 'Số tiền (VND)']);
            foreach ($expenses as $expense) {
                fputcsv($output, [
                    date('d/m/Y', strtotime($expense->date)),
                    $expense->created_at ? date('d/m/Y H:i', strtotime($expense->created_at)) : '',
                    $expense->category->name ?? 'Không danh mục',
                    $expense->description,
                    $expense->amount,
                ]);
            }
            fclose($output);
        }, 'chi-tieu-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // 2. Hiển thị Form thêm mới (Hàm này đang bị thiếu gây ra lỗi)
    public function create() {
        foreach (['Ăn uống', 'Đi lại (Xăng xe)', 'Tiền nhà/Điện nước', 'Mua sắm', 'Giải trí', 'Y tế', 'Học tập', 'Hóa đơn', 'Khác'] as $name) {
            Category::firstOrCreate(
                ['user_id' => Auth::id(), 'type' => 0, 'name' => $name],
                ['note' => 'Danh mục mặc định']
            );
        }

        // Lấy danh mục loại "Chi tiêu" (type = 0)
        $categories = Category::where('user_id', Auth::id())
                              ->where('type', 0) 
                              ->get();
        return view('expenses.create', compact('categories'));
    }

    // 3. Xử lý lưu dữ liệu
    public function store(Request $request) {
        // Định nghĩa thông báo lỗi Tiếng Việt
        $messages = [
            'amount.required' => 'Vui lòng nhập số tiền.',
            'amount.numeric' => 'Số tiền phải là một con số.',
            'amount.min' => 'Số tiền phải lớn hơn 0 (Tối thiểu 1,000đ).', // <--- Đây là dòng báo lỗi bạn cần
            'date.required' => 'Vui lòng chọn ngày tháng.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
        ];

        $request->validate([
            'amount' => 'required|numeric|min:1000', // min:1000 đã bao gồm việc chặn số 0 và số âm
            'date' => 'required|date',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', Auth::id())->where('type', 0)),
            ],
        ], $messages); // <--- Nhớ truyền biến $messages vào đây

        Expense::create([
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
            'note' => '',
        ]);

        return redirect('/expenses')->with('success', 'Đã thêm khoản chi thành công!');
    }

    // 4. Hiển thị Form Sửa
    public function edit($id) {
        $expense = Expense::where('user_id', Auth::id())->findOrFail($id);
        $categories = Category::where('user_id', Auth::id())->where('type', 0)->get();

        return view('expenses.edit', compact('expense', 'categories'));
    }

    // 5. Xử lý Cập nhật
    public function update(Request $request, $id) {
        // Định nghĩa thông báo lỗi Tiếng Việt
        $messages = [
            'amount.required' => 'Vui lòng nhập số tiền.',
            'amount.numeric' => 'Số tiền phải là một con số.',
            'amount.min' => 'Số tiền phải lớn hơn 0 (Tối thiểu 1,000đ).', // <--- Đây là dòng báo lỗi bạn cần
            'date.required' => 'Vui lòng chọn ngày tháng.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
        ];

        $request->validate([
            'amount' => 'required|numeric|min:1000', // min:1000 đã bao gồm việc chặn số 0 và số âm
            'date' => 'required|date',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($query) => $query->where('user_id', Auth::id())->where('type', 0)),
            ],
        ], $messages); // <--- Nhớ truyền biến $messages vào đây

        $expense = Expense::where('user_id', Auth::id())->findOrFail($id);

        $expense->update([
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
            'category_id' => $request->category_id,
        ]);

        return redirect('/expenses')->with('success', 'Đã cập nhật khoản chi thành công!');
    }

    // 6. Xử lý Xóa
    public function destroy($id) {
        $expense = Expense::where('user_id', Auth::id())->findOrFail($id);
        $expense->delete();

        return redirect('/expenses')->with('success', 'Đã xóa khoản chi thành công!');
    }
}
