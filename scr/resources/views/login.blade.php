@extends('layouts.app')

@section('title', 'Đăng nhập hệ thống')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-6 col-lg-5">
        
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-5">
                
                <div class="text-center mb-4">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 230px; height: 115px;">
                        <img src="{{ asset('images/moneyflow-logo.jpg') }}" alt="MoneyFlow - Quản lý chi tiêu" style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <h4 class="fw-bold text-dark">Chào mừng trở lại!</h4>
                    <p class="text-muted small">Vui lòng đăng nhập để tiếp tục quản lý tài chính.</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input type="email" class="form-control rounded-3 @error('email') is-invalid @enderror" 
                               id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required autofocus
                               oninvalid="this.setCustomValidity('Vui lòng nhập địa chỉ Email của bạn')"
                                oninput="this.setCustomValidity('')">
                        <label for="email" class="text-muted"><i class="bi bi-envelope me-1"></i> Địa chỉ Email</label>
                    </div>

                    <div class="form-floating mb-4"> <input type="password" class="form-control rounded-3 @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="Mật khẩu" required
                               oninvalid="this.setCustomValidity('Vui lòng nhập mật khẩu')"
                                oninput="this.setCustomValidity('')">
                        <label for="password" class="text-muted"><i class="bi bi-key me-1"></i> Mật khẩu</label>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm hover-scale">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Đăng Nhập
                        </button>
                    </div>

                    <div class="text-center position-relative my-4">
                        <hr class="text-muted opacity-25">
                        <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">
                            Hoặc
                        </span>
                    </div>

                    <div class="text-center">
                        <p class="text-muted small mb-0">Chưa có tài khoản?</p>
                        <a href="{{ url('/register') }}" class="btn btn-link text-decoration-none fw-bold text-primary">
                            Đăng ký tài khoản mới
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-4 text-muted small opacity-75">
            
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
