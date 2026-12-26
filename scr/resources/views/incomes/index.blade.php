@extends('layouts.app')
@section('title', 'Quản lý Thu nhập')

@section('content')
<div class="row mb-4 transaction-index-page income-page">
    <div class="col-md-12">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body py-3">
                <form action="{{ route('incomes.index') }}" method="GET" class="row g-3 align-items-center">
                    
                    <div class="col-12 col-md-3">
                        <h5 class="m-0 fw-bold text-success">
                            <i class="bi bi-wallet2 me-2"></i> Thu Nhập
                        </h5>
                    </div>

                    <div class="col-12 col-md-9">
                        <div class="d-flex gap-2 justify-content-md-end flex-wrap">
                            <select name="category_id" onchange="this.form.submit()" class="form-select form-select-sm shadow-none" style="max-width: 150px;">
                                <option value="">Tất cả danh mục</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="month" onchange="this.form.submit()" class="form-select form-select-sm shadow-none" style="width: 100px;">
                                <option value="">Tháng</option>
                                @for($m=1; $m<=12; $m++)
                                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                                @endfor
                            </select>

                            <select name="year" onchange="this.form.submit()" class="form-select form-select-sm shadow-none" style="width: 90px;">
                                <option value="">Năm</option>
                                @for($y=date('Y'); $y>=2020; $y--)
                                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>

                            <!-- <button type="submit" class="btn btn-sm btn-success fw-bold">
                                <i class="bi bi-funnel"></i> Lọc
                            </button> -->
                            
                            <a href="{{ route('incomes.index') }}" class="btn btn-sm btn-outline-secondary" title="Bỏ lọc">
                                <i class="bi bi-x-lg"></i>
                            </a>

                            <a href="{{ route('incomes.export', request()->query()) }}" class="btn btn-sm btn-outline-success" title="Xuất CSV">
                                <i class="bi bi-download me-1"></i> Xuất CSV
                            </a>

                            <a href="{{ route('incomes.create') }}" class="btn btn-sm btn-success fw-bold ms-2 shadow-sm">
                                <i class="bi bi-plus-lg"></i> Thêm mới khoản thu
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-success border-0 shadow-sm d-flex justify-content-between align-items-center mb-4" role="alert">
            <div>
                <i class="bi bi-check-circle-fill me-2"></i> 
                Tổng thu nhập theo bộ lọc hiện tại:
            </div>
            <div class="fs-4 fw-bold">
                +{{ number_format($totalAmount) }} đ
            </div>
        </div>

        <div class="card shadow border-0 rounded-4 overflow-hidden income-list-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-secondary small text-uppercase">Ngày tháng</th>
                                <th class="py-3 text-secondary small text-uppercase">Danh mục</th>
                                <th class="py-3 text-secondary small text-uppercase">Diễn giải</th>
                                <th class="py-3 text-secondary small text-uppercase text-end">Số tiền</th>
                                <th class="pe-4 py-3 text-secondary small text-uppercase text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($incomes as $income)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ date('d/m/Y', strtotime($income->date)) }}</div>
                                    <small class="text-muted d-block">Thời gian thêm: {{ $income->created_at ? date('d/m/Y H:i', strtotime($income->created_at)) : 'Chưa rõ' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                        {{ $income->category->name ?? 'Không danh mục' }}
                                    </span>
                                </td>
                                <td class="text-muted small">
                                    {{ Str::limit($income->description, 50) }}
                                </td>
                                <td class="text-end fw-bold text-success fs-6">
                                    +{{ number_format($income->amount) }} đ
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('incomes.edit', $income->id) }}" class="btn btn-sm income-edit-button" title="Sửa">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('incomes.destroy', $income->id) }}" method="POST" onsubmit="return confirm('Xóa khoản này?');">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn btn-sm transaction-delete-button income-delete-button" title="Xóa">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <div class="mb-3"><i class="bi bi-inbox fs-1 opacity-25"></i></div>
                                    <p>Chưa có dữ liệu nào phù hợp.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($incomes->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $incomes->links() }} 
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
