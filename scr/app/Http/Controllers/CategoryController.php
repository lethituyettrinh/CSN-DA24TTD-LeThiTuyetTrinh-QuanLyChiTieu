<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Models\Expense; 
use App\Models\Income;  

class CategoryController extends Controller
{
    // 1. Hiển thị danh sách danh mục
    public function index()
    {
        $userId = Auth::id();
        
        // Lấy danh mục Thu (type = 1)
        $incomeCategories = Category::where('user_id', $userId)->where('type', 1)->get();
        
        // Lấy danh mục Chi (type = 0)
        $expenseCategories = Category::where('user_id', $userId)->where('type', 0)->get();

        return view('categories.index', compact('incomeCategories', 'expenseCategories'));
    }

    // 2. Xử lý Thêm mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:0,1', // 0 là Chi, 1 là Thu
        ]);

        Category::create([
            'name' => $request->name,
            'type' => $request->type,
            'user_id' => Auth::id(),
            'note' => $request->note,
        ]);

        return redirect()->back()->with('success', 'Đã thêm danh mục mới!');
    }

    // 3. Xử lý Xóa
    public function destroy($id)
    {
        $category = Category::where('user_id', Auth::id())->findOrFail($id);

        $hasTransactions = Expense::where('category_id', $id)->exists()
            || Income::where('category_id', $id)->exists();

        if ($hasTransactions) {
            return back()->with('error', 'Không thể xóa danh mục này vì đang chứa giao dịch.');
        }

        // 1. Kiểm tra xem Danh mục này có đang nằm trong bảng Chi tiêu (Expense) không?
        $expenseCount = Expense::where('category_id', $id)->count();
        if ($expenseCount > 0) {
            return back()->with('error', 'Không thể xóa! Danh mục này đang chứa ' . $expenseCount . ' khoản chi. Hãy xóa các khoản chi đó trước.');
        }

        // 2. Kiểm tra xem Danh mục này có đang nằm trong bảng Thu nhập (Income) không?
        $incomeCount = Income::where('category_id', $id)->count();
        if ($incomeCount > 0) {
            return back()->with('error', 'Không thể xóa! Danh mục này đang chứa ' . $incomeCount . ' khoản thu. Hãy xóa các khoản thu đó trước.');
        }

        // 3. Nếu sạch sẽ (không dính dáng gì) thì mới cho xóa
        $category->delete();

        return back()->with('success', 'Đã xóa danh mục thành công!');
    }

    // ... (Giữ nguyên các hàm index, store, destroy cũ) ...

    // 4. Xử lý Cập nhật danh mục
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:0,1',
        ]);

        $category = Category::where('user_id', Auth::id())->findOrFail($id);
        
        $category->update([
            'name' => $request->name,
            'type' => $request->type,
            'note' => $request->note,
        ]);

        return redirect()->back()->with('success', 'Cập nhật danh mục thành công!');
    }
}
