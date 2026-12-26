@extends('layouts.app')

@section('title', 'Đăng ký tài khoản mới')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="col-md-6 col-lg-5">
        
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden my-4">
            <div class="card-body p-5">
                
                <div class="text-center mb-4">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 230px; height: 115px;">
                        <img src="{{ asset('images/moneyflow-logo.jpg') }}" alt="MoneyFlow - Quản lý chi tiêu" style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <h4 class="fw-bold text-dark">Tạo tài khoản mới</h4>
                    <p class="text-muted small">Bắt đầu hành trình quản lý tài chính của bạn ngay hôm nay.</p>
                </div>

                <form method="POST" action="{{ url('/register') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control rounded-3 @error('name') is-invalid @enderror" 
                               id="name" name="name" placeholder="Họ và tên" value="{{ old('name') }}" required autofocus
                               oninvalid="this.setCustomValidity('Vui lòng nhập họ và tên của bạn')"
                                oninput="this.setCustomValidity('')">
                        <label for="name" class="text-muted"><i class="bi bi-person me-1"></i> Họ và tên hiển thị</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="email" class="form-control rounded-3 @error('email') is-invalid @enderror" 
                               id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required
                               oninvalid="this.setCustomValidity('Vui lòng nhập địa chỉ Email hợp lệ')"
                                oninput="this.setCustomValidity('')">
                        <label for="email" class="text-muted"><i class="bi bi-envelope me-1"></i> Địa chỉ Email</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="password" class="form-control rounded-3 @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="Mật khẩu" required
                               oninvalid="this.setCustomValidity('Vui lòng tạo mật khẩu (tối thiểu 6 ký tự)')"
                                oninput="this.setCustomValidity('')">
                        <label for="password" class="text-muted"><i class="bi bi-lock me-1"></i> Mật khẩu (Ít nhất 6 ký tự)</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" class="form-control rounded-3" 
                               id="password_confirmation" name="password_confirmation" placeholder="Xác nhận mật khẩu" required
                               oninvalid="this.setCustomValidity('Vui lòng nhập lại mật khẩu để xác nhận')"
                            oninput="this.setCustomValidity('')">
                        <label for="password_confirmation" class="text-muted"><i class="bi bi-check2-square me-1"></i> Nhập lại mật khẩu</label>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm hover-scale">
                            <i class="bi bi-person-plus-fill me-2"></i> Đăng Ký Ngay
                        </button>
                    </div>

                    <!-- <p class="text-center small text-muted mb-4" style="font-size: 0.8rem;">
                        Bằng việc đăng ký, bạn đồng ý với <a href="#" class="text-decoration-none">Điều khoản sử dụng</a> và <a href="#" class="text-decoration-none">Chính sách bảo mật</a> của chúng tôi.
                    </p> -->

                    <div class="text-center position-relative my-4">
                        <hr class="text-muted opacity-25">
                        <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">
                            Đã có tài khoản?
                        </span>
                    </div>

                    <div class="text-center">
                        <a href="{{ url('/login') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold shadow-sm">
                            Đăng nhập tại đây
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-3 text-muted small opacity-75 pb-4">
        </div>

    </div>
</div>

<style>
    .hover-scale {
        transition: transform 0.2s ease;
    }
    .hover-scale:hover {
        transform: scale(1.02);
    }
    .form-control:focus {
        border-color: #ed4f7b;
        box-shadow: 0 0 0 0.25rem rgba(237, 79, 123, 0.15);
    }
</style>
@endsection
