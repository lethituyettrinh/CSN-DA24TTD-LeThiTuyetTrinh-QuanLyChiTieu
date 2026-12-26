@extends('layouts.app')
@section('title', 'Chỉnh sửa khoản thu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-success text-white py-3 rounded-top-4 text-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Cập Nhật Thu Nhập</h5>
            </div>
            
            <div class="card-body p-4">
                <form method="POST" action="{{ route('incomes.update', $income->id) }}">
                    @csrf
                    @method('PUT') 
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Số tiền nhận</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-success bg-opacity-10 text-success border-success border-opacity-25">
                                <i class="bi bi-wallet2"></i>
                            </span>
                            <input type="number" 
                                   name="amount" 
                                   class="form-control text-success fw-bold fs-4 border-success border-opacity-25 @error('amount') is-invalid @enderror" 
                                   value="{{ $income->amount }}" 
                                   placeholder="0"
                                   min="1000" 
                                   step="1"
                                   required 
                                   autofocus
                                   oninvalid="this.setCustomValidity('Số tiền phải lớn hơn 0 (Tối thiểu 1,000đ)')"
                                   oninput="this.setCustomValidity('')">
                            <span class="input-group-text bg-white text-muted border-success border-opacity-25">đ</span>
                        </div>
                        @error('amount')
                            <div class="text-danger small mt-1 ps-1 fw-bold">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Ngày nhận</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-calendar-check"></i></span>
                            <input type="date" name="date" class="form-control" 
                                   value="{{ $income->date }}" 
                                   required
                                   oninvalid="this.setCustomValidity('Vui lòng chọn ngày tháng')"
                                   oninput="this.setCustomValidity('')">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Nguồn thu</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-briefcase"></i></span>
                            <select name="category_id" class="form-select" required>
                                <option value="" disabled>-- Chọn nguồn thu --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $income->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Diễn giải</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-pencil"></i></span>
                            <textarea name="description" class="form-control" rows="2">{{ $income->description }}</textarea>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg shadow-sm fw-bold">
                            <i class="bi bi-check2-circle me-2"></i> Lưu Thay Đổi
                        </button>
                        <a href="{{ route('incomes.index') }}" class="btn btn-light text-muted fw-bold">
                            Hủy bỏ
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

