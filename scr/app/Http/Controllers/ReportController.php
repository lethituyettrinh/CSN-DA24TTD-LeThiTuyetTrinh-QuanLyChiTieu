<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        $type = $request->input('type', 'expense'); // Mặc định là xem 'expense' (Chi tiêu)

        // 1. SỐ LIỆU TỔNG QUAN (Luôn tính cả 2 để hiện 3 cái thẻ trên cùng)
        $totalIncome = Income::where('user_id', $userId)
                        ->whereMonth('date', $month)->whereYear('date', $year)->sum('amount');
        $totalExpense = Expense::where('user_id', $userId)
                        ->whereMonth('date', $month)->whereYear('date', $year)->sum('amount');
        $balance = $totalIncome - $totalExpense;

        // 2. XỬ LÝ DỮ LIỆU THEO LOẠI (THU HOẶC CHI)
        if ($type == 'income') {
            $records = Income::where('user_id', $userId)
                        ->whereMonth('date', $month)->whereYear('date', $year)
                        ->with('category')->get();
            $reportTitle = "Thu Nhập";
        } else {
            $records = Expense::where('user_id', $userId)
                        ->whereMonth('date', $month)->whereYear('date', $year)
                        ->with('category')->get();
            $reportTitle = "Chi Tiêu";
        }
        
        // Gom nhóm dữ liệu để vẽ Biểu đồ Tròn & Bảng chi tiết
        $categoryData = [];
        foreach ($records as $record) {
            $catName = $record->category->name ?? 'Khác';
            if (!isset($categoryData[$catName])) $categoryData[$catName] = 0;
            $categoryData[$catName] += $record->amount;
        }
        $chartPieLabels = array_keys($categoryData);
        $chartPieData = array_values($categoryData);

        // 3. BIỂU ĐỒ ĐƯỜNG (XU HƯỚNG) - Cũng đổi theo loại Thu/Chi
        if ($type == 'income') {
            $dailyQuery = Income::where('user_id', $userId);
        } else {
            $dailyQuery = Expense::where('user_id', $userId);
        }

        $dailyData = $dailyQuery->whereMonth('date', $month)->whereYear('date', $year)
            ->selectRaw('DATE(date) as day, SUM(amount) as total')
            ->groupBy('day')->pluck('total', 'day');

        $chartLineLabels = [];
        $chartLineData = [];
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateString = Carbon::createFromDate($year, $month, $d)->format('Y-m-d');
            $chartLineLabels[] = $d;
            $chartLineData[] = $dailyData[$dateString] ?? 0;
        }

        return view('reports.index', compact(
            'month', 'year', 'type', 'reportTitle', // Truyền thêm biến type và title
            'totalIncome', 'totalExpense', 'balance',
            'chartPieLabels', 'chartPieData', 'categoryData',
            'chartLineLabels', 'chartLineData'
        ));
    }
}