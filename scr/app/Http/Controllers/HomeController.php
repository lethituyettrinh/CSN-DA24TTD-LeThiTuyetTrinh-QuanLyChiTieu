<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Income;
use App\Models\Expense;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = Auth::id();
        $currentMonth = date('m');
        $currentYear = date('Y');

        // 1. Số liệu Tổng (Như cũ)
        $totalIncome = Income::where('user_id', $userId)->sum('amount');
        $totalExpense = Expense::where('user_id', $userId)->sum('amount');
        $balance = $totalIncome - $totalExpense;

        // 2. Giao dịch gần đây (Như cũ)
        $incomes = Income::where('user_id', $userId)->with('category')->latest('date')->take(5)->get();
        $expenses = Expense::where('user_id', $userId)->with('category')->latest('date')->take(5)->get();
        $recentTransactions = $incomes->merge($expenses)->sortByDesc('date')->take(5);

        // --- 3. DỮ LIỆU BIỂU ĐỒ (Mới): SO SÁNH THU/CHI THEO NGÀY TRONG THÁNG NÀY ---
        
        // Lấy dữ liệu Thu theo ngày
        $incData = Income::where('user_id', $userId)
            ->whereMonth('date', $currentMonth)->whereYear('date', $currentYear)
            ->selectRaw('DATE(date) as day, SUM(amount) as total')
            ->groupBy('day')->pluck('total', 'day');

        // Lấy dữ liệu Chi theo ngày
        $expData = Expense::where('user_id', $userId)
            ->whereMonth('date', $currentMonth)->whereYear('date', $currentYear)
            ->selectRaw('DATE(date) as day, SUM(amount) as total')
            ->groupBy('day')->pluck('total', 'day');

        // Tạo khung dữ liệu cho biểu đồ (Từ ngày 1 đến hết tháng)
        $labels = [];
        $dataIncome = [];
        $dataExpense = [];
        $daysInMonth = Carbon::now()->daysInMonth;

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = Carbon::createFromDate($currentYear, $currentMonth, $d)->format('Y-m-d');
            $labels[] = $d; // Ngày 1, 2, 3...
            $dataIncome[] = $incData[$date] ?? 0;
            $dataExpense[] = $expData[$date] ?? 0;
        }

        return view('welcome', compact(
            'totalIncome', 'totalExpense', 'balance', 'recentTransactions',
            'labels', 'dataIncome', 'dataExpense' // Dữ liệu biểu đồ mới
        ));
    }
}