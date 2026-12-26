@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0 rounded-3">
            <div class="card-body p-5 text-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4 shadow-sm overflow-hidden" 
                     style="width: 100px; height: 100px; font-size: 40px; border: 4px solid #f8f9fa;">
                    @if($user->avatar)
                        <img src="{{ asset('storage/'.$user->avatar) }}" alt="Ảnh đại diện của {{ $user->name }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>

                <h3 class="fw-bold mb-1">{{ $user->name }}</h3>
                <p class="text-muted mb-4">
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                        Thành viên chính thức
                    </span>
                </p>

                <div class="card bg-light border-0 rounded-3 mb-4 text-start mx-auto" style="max-width: 500px;">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white p-2 rounded-circle shadow-sm me-3 text-primary">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Địa chỉ Email</small>
                                <span class="fw-bold text-dark">{{ $user->email }}</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <div class="bg-white p-2 rounded-circle shadow-sm me-3 text-primary">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Ngày tham gia</small>
                                <span class="fw-bold text-dark">{{ date('d/m/Y', strtotime($user->created_at)) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-outline-primary fw-bold px-4" data-bs-toggle="modal" data-bs-target="#editInfoModal">
                        <i class="bi bi-pencil-square me-1"></i> Chỉnh sửa thông tin
                    </button>

                    <button type="button" class="btn btn-outline-danger fw-bold px-4" data-bs-toggle="modal" data-bs-target="#changePassModal">
                        <i class="bi bi-shield-lock me-1"></i> Đổi mật khẩu
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editInfoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-lines-fill"></i> Cập nhật hồ sơ</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Họ và tên hiển thị</label>
                        <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Ảnh đại diện</label>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control form-control-lg @error('avatar') is-invalid @enderror">
                        <small class="text-muted">Chọn JPG, PNG, GIF hoặc WEBP, tối đa 2MB.</small>
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Địa chỉ Email</label>
                        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        <small class="text-muted fst-italic">Lưu ý: Email dùng để đăng nhập.</small>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="changePassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-key-fill"></i> Đổi mật khẩu bảo mật</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="••••••" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="alert alert-warning py-2 small border-0">
                        <i class="bi bi-info-circle"></i> Mật khẩu mới cần tối thiểu 6 ký tự.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Mật khẩu mới</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Nhập lại mật khẩu mới</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-danger fw-bold px-4">Xác nhận đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Kiểm tra lỗi Đổi mật khẩu
        @if($errors->has('current_password') || $errors->has('password'))
            var passModal = new bootstrap.Modal(document.getElementById('changePassModal'));
            passModal.show();
        @endif

        // 2. Kiểm tra lỗi Cập nhật thông tin (Email trùng...)
        @if($errors->has('name') || $errors->has('email') || $errors->has('avatar'))
            var infoModal = new bootstrap.Modal(document.getElementById('editInfoModal'));
            infoModal.show();
        @endif
    });
</script>

@endsection
