@extends('layouts.app')
@section('title', 'Quản lý Danh mục')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 h-100">
            <div class="card-header bg-primary text-white fw-bold py-3">
                <i class="bi bi-plus-circle-fill me-2"></i> Tạo Danh Mục Mới
            </div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Tên danh mục</label>
                        <input type="text" name="name" class="form-control form-control-lg" placeholder="VD: Tiền nhà, Lương..." required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Loại danh mục</label>
                        <div class="d-flex gap-2">
                            <div class="form-check flex-fill p-0">
                                <input type="radio" class="btn-check" name="type" id="type-expense" value="0" checked autocomplete="off">
                                <label class="btn btn-outline-danger category-expense-toggle w-100 fw-bold" for="type-expense">
                                    <i class="bi bi-arrow-up-right-circle"></i> Chi Tiêu
                                </label>
                            </div>
                            <div class="form-check flex-fill p-0">
                                <input type="radio" class="btn-check" name="type" id="type-income" value="1" autocomplete="off">
                                <label class="btn btn-outline-success w-100 fw-bold" for="type-income">
                                    <i class="bi bi-arrow-down-left-circle"></i> Thu Nhập
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase">Ghi chú (Tùy chọn)</label>
                        <textarea name="note" class="form-control" rows="2" placeholder="Mô tả ngắn..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                        <i class="bi bi-save"></i> Lưu Danh Mục
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card shadow border-0 rounded-4 overflow-hidden h-100 category-list-card">
            <div class="card-header bg-white border-bottom-0 pb-2 pt-3 category-tabs-header">
                <ul class="nav nav-tabs card-header-tabs" id="categoryTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold text-danger" id="expense-tab" data-bs-toggle="tab" data-bs-target="#expense-pane" type="button">
                            <i class="bi bi-cart3"></i> Danh mục Chi Tiêu
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold text-success" id="income-tab" data-bs-toggle="tab" data-bs-target="#income-pane" type="button">
                            <i class="bi bi-wallet2"></i> Danh mục Thu Nhập
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-0 pt-2 category-list-body">
                <div class="tab-content" id="categoryTabContent">
                    
                    <div class="tab-pane fade show active" id="expense-pane" role="tabpanel">
                        @include('categories._list', ['categories' => $expenseCategories, 'color' => 'danger', 'icon' => 'bi-cart'])
                    </div>

                    <div class="tab-pane fade" id="income-pane" role="tabpanel">
                        @include('categories._list', ['categories' => $incomeCategories, 'color' => 'success', 'icon' => 'bi-wallet'])
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- 
    BLOCK PHỤ: Danh sách lặp lại (Để đỡ viết code 2 lần cho Thu và Chi) 
    Bạn có thể để đoạn này ngay trong file này (cuối file) 
--}}

<div class="modal fade" id="categoryDeleteModal" tabindex="-1" aria-labelledby="categoryDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content category-delete-dialog">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="categoryDeleteModalLabel">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body pt-2">Bạn có chắc chắn muốn xóa danh mục này không?</div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn category-delete-cancel" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn category-delete-confirm" id="confirmCategoryDelete">Xóa</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteModalElement = document.getElementById('categoryDeleteModal');
        const confirmDeleteButton = document.getElementById('confirmCategoryDelete');
        let pendingDeleteForm = null;

        if (!deleteModalElement || !confirmDeleteButton || typeof bootstrap === 'undefined') return;

        const deleteModal = new bootstrap.Modal(deleteModalElement);
        const deleteDialog = deleteModalElement.querySelector('.category-delete-dialog');
        document.querySelectorAll('.category-delete-button').forEach(function (button) {
            button.addEventListener('click', function () {
                pendingDeleteForm = button.closest('form');
                if (deleteDialog) deleteDialog.classList.toggle('income-delete-dialog', button.dataset.categoryType === 'success');
                deleteModal.show();
            });
        });

        confirmDeleteButton.addEventListener('click', function () {
            if (pendingDeleteForm) pendingDeleteForm.submit();
        });

        const expenseTab = document.getElementById('expense-tab');
        const incomeTab = document.getElementById('income-tab');
        const expenseType = document.getElementById('type-expense');
        const incomeType = document.getElementById('type-income');

        if (expenseTab && incomeTab && expenseType && incomeType) {
            expenseTab.addEventListener('shown.bs.tab', function () {
                expenseType.checked = true;
            });
            incomeTab.addEventListener('shown.bs.tab', function () {
                incomeType.checked = true;
            });
        }
    });
</script>
@endpush

{{-- ĐỊNH NGHĨA SUB-VIEW NGAY TẠI ĐÂY ĐỂ TIỆN LỢI --}}
@section('scripts')
@endsection
