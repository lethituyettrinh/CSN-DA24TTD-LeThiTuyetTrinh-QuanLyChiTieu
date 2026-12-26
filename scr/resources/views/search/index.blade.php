@extends('layouts.app')

@section('title', 'Tìm kiếm giao dịch - CashFlow')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Tìm kiếm giao dịch</h4>
        <p class="text-muted mb-0">
            @if($query !== '')
                Kết quả cho: <strong class="text-dark">“{{ $query }}”</strong> · {{ $results->count() }} giao dịch
            @else
                Nhập nội dung, danh mục, số tiền hoặc ngày để tìm kiếm.
            @endif
        </p>
    </div>
    <a href="{{ url('/') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-1"></i>Về trang chủ</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @forelse($results as $item)
            <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom">
                <div class="rounded-circle d-flex align-items-center justify-content-center {{ $item['type'] === 'Thu nhập' ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $item['color'] }}" style="width:44px;height:44px;flex:0 0 44px;">
                    <i class="bi {{ $item['type'] === 'Thu nhập' ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }}"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold">{{ $item['description'] }}</div>
                    <div class="small text-muted">{{ $item['type'] }} · {{ $item['category'] }}</div>
                    <div class="small text-muted">Ngày giao dịch: {{ date('d/m/Y', strtotime($item['date'])) }} · Thêm lúc: {{ $item['created_at'] ? date('H:i d/m/Y', strtotime($item['created_at'])) : 'Chưa rõ' }}</div>
                </div>
                <div class="text-end">
                    <div class="fw-bold {{ $item['color'] }}">{{ $item['type'] === 'Thu nhập' ? '+' : '-' }}{{ number_format($item['amount']) }} đ</div>
                    <a href="{{ $item['url'] }}" class="small text-decoration-none text-primary">Xem / sửa</a>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5">
                <i class="bi bi-search fs-1 text-primary opacity-50"></i>
                <h5 class="mt-3 text-dark">Không tìm thấy giao dịch</h5>
                <p class="mb-0">Hãy thử từ khóa khác, tên danh mục, số tiền hoặc ngày.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
