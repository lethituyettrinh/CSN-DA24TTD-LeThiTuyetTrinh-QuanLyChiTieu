<div class="list-group list-group-flush">
    @forelse($categories as $cat)
        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div class="d-flex align-items-center">
                <div class="bg-{{ $color }} bg-opacity-10 text-{{ $color }} rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">{{ $cat->name }}</h6>
                    <small class="text-muted">{{ $cat->note ?? 'Không có mô tả' }}</small>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button class="btn btn-sm category-edit-button {{ $color === 'success' ? 'income-category-action' : 'expense-category-action' }}" data-bs-toggle="modal" data-bs-target="#editModal{{ $cat->id }}">
                    <i class="bi bi-pencil-square"></i>
                </button>

                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này không?');">
                    @csrf @method('DELETE')
                    <button type="button" class="btn btn-sm category-delete-button {{ $color === 'success' ? 'income-category-action' : 'expense-category-action' }}" data-category-type="{{ $color }}" title="Xóa danh mục"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>

        <div class="modal fade" id="editModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-{{ $color }} text-white">
                        <h5 class="modal-title fw-bold">Chỉnh sửa danh mục</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('categories.update', $cat->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="type" value="{{ $cat->type }}"> <div class="mb-3">
                                <label class="form-label fw-bold">Tên danh mục</label>
                                <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ghi chú</label>
                                <textarea name="note" class="form-control" rows="2">{{ $cat->note }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-{{ $color }} fw-bold">Lưu Thay Đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @empty
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted opacity-25"></i>
            <p class="text-muted mt-2">Chưa có danh mục nào.</p>
        </div>
    @endforelse
</div>
