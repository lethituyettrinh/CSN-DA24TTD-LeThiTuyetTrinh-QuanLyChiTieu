<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Income;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function suggestions(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 1) {
            return response()->json(['categories' => [], 'transactions' => []]);
        }

        $like = '%' . $query . '%';
        $categories = Category::query()
            ->where('user_id', Auth::id())
            ->where('name', 'like', $like)
            ->orderBy('name')
            ->limit(6)
            ->get(['id', 'name', 'type'])
            ->map(fn (Category $category) => [
                'name' => $category->name,
                'type' => $category->type === 1 ? 'Thu nhập' : 'Chi tiêu',
                'url' => route('search', ['q' => $category->name]),
            ])->values();

        $incomes = $this->searchModel(Income::query(), Auth::id(), $query)
            ->limit(4)
            ->get()
            ->map(fn (Income $item) => $this->suggestionResult($item, 'Thu nhập', route('incomes.edit', $item->id)));

        $expenses = $this->searchModel(Expense::query(), Auth::id(), $query)
            ->limit(4)
            ->get()
            ->map(fn (Expense $item) => $this->suggestionResult($item, 'Chi tiêu', route('expenses.edit', $item->id)));

        return response()->json([
            'categories' => $categories,
            'transactions' => $incomes->concat($expenses)->sortByDesc('created_at')->values(),
        ]);
    }

    public function index(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $userId = Auth::id();

        $incomes = $this->searchModel(Income::query(), $userId, $query)
            ->get()
            ->map(fn (Income $item) => $this->formatResult($item, 'Thu nhập', 'text-success', route('incomes.edit', $item->id)));

        $expenses = $this->searchModel(Expense::query(), $userId, $query)
            ->get()
            ->map(fn (Expense $item) => $this->formatResult($item, 'Chi tiêu', 'text-danger', route('expenses.edit', $item->id)));

        $results = $incomes->concat($expenses)
            ->sortByDesc(fn (array $item) => $item['created_at'] ?: $item['date'])
            ->values();

        return view('search.index', compact('query', 'results'));
    }

    private function searchModel($model, int $userId, string $query)
    {
        return $model->where('user_id', $userId)
            ->with('category')
            ->when($query !== '', function ($builder) use ($query) {
                $like = '%' . $query . '%';
                $builder->where(function ($search) use ($like) {
                    $search->where('description', 'like', $like)
                        ->orWhere('note', 'like', $like)
                        ->orWhere('amount', 'like', $like)
                        ->orWhere('date', 'like', $like)
                        ->orWhereHas('category', fn ($category) => $category->where('name', 'like', $like));
                });
            })
            ->latest('date')
            ->latest('created_at')
            ->limit(100);
    }

    private function formatResult($item, string $type, string $color, string $url): array
    {
        return [
            'id' => $item->id,
            'type' => $type,
            'color' => $color,
            'description' => $item->description ?: ($item->category->name ?? 'Không có diễn giải'),
            'category' => $item->category->name ?? 'Không danh mục',
            'amount' => $item->amount,
            'date' => $item->date,
            'created_at' => $item->created_at,
            'url' => $url,
        ];
    }

    private function suggestionResult($item, string $type, string $url): array
    {
        return [
            'title' => $item->description ?: ($item->category->name ?? 'Không có diễn giải'),
            'category' => $item->category->name ?? 'Không danh mục',
            'type' => $type,
            'amount' => number_format($item->amount) . ' đ',
            'created_at' => $item->created_at?->timestamp ?? 0,
            'url' => $url,
        ];
    }
}
