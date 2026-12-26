@extends('layouts.app')
@section('title', 'Tham khảo cách tiết kiệm chi tiêu')
@section('content')
<div class="tip-page">
    <section class="tip-hero">
        <div class="tip-eyebrow">MoneyFlow · Gợi ý thực hành</div>
        <h1>Tham khảo cách tiết kiệm chi tiêu</h1>
        <p>Những thói quen nhỏ dưới đây giúp bạn nhìn rõ dòng tiền, giảm các khoản chi không cần thiết và tạo dư địa cho mục tiêu dài hạn.</p>
    </section>

    <div class="tip-grid">
        <article class="tip-card">
            <span class="tip-number">1</span>
            <h3>Ghi lại mọi khoản chi</h3>
            <p>Nhập giao dịch ngay sau khi phát sinh, kể cả khoản nhỏ. Sau 2–4 tuần, xem lại báo cáo để nhận diện nhóm chi tiêu lặp lại hoặc vượt kế hoạch.</p>
        </article>
        <article class="tip-card">
            <span class="tip-number">2</span>
            <h3>Ưu tiên tiết kiệm trước</h3>
            <p>Khi nhận thu nhập, tách một khoản cố định cho tiết kiệm hoặc quỹ dự phòng trước khi phân bổ cho chi tiêu tùy ý. Có thể đặt lịch chuyển tự động nếu ngân hàng hỗ trợ.</p>
        </article>
        <article class="tip-card">
            <span class="tip-number">3</span>
            <h3>Chia nhu cầu và mong muốn</h3>
            <p>Đánh dấu các khoản thiết yếu như ăn uống, nhà ở, đi lại và các khoản có thể trì hoãn. Khi ngân sách bị căng, cắt nhóm “mong muốn” trước.</p>
        </article>
        <article class="tip-card">
            <span class="tip-number">4</span>
            <h3>Quy tắc chờ 24 giờ</h3>
            <p>Với món đồ không thiết yếu, hãy chờ ít nhất 24 giờ trước khi mua. Nếu sau thời gian đó vẫn cần và còn ngân sách, hãy quyết định.</p>
        </article>
        <article class="tip-card">
            <span class="tip-number">5</span>
            <h3>Rà soát khoản chi định kỳ</h3>
            <p>Kiểm tra phí đăng ký, gói dịch vụ, giao hàng và các khoản tự động mỗi tháng. Hủy hoặc hạ cấp những dịch vụ ít sử dụng.</p>
        </article>
        <article class="tip-card">
            <span class="tip-number">6</span>
            <h3>Xây quỹ dự phòng</h3>
            <p>Quỹ dự phòng dành cho các khoản phát sinh ngoài kế hoạch như sửa chữa, y tế hoặc mất thu nhập. Bắt đầu từ số nhỏ, giữ riêng và chỉ dùng đúng mục đích.</p>
        </article>
    </div>

    <div class="tip-note"><strong>Gợi ý dùng MoneyFlow:</strong> tạo danh mục riêng cho “Thiết yếu”, “Mua sắm”, “Giải trí” và “Tiết kiệm”, sau đó xem báo cáo theo tháng để điều chỉnh tỷ lệ phù hợp với thu nhập thực tế.</div>

    <div class="tip-actions">
        <a class="tip-back" href="{{ url('/') }}"><i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard</a>
        <a class="btn btn-primary fw-bold" href="{{ route('tips.six-jars') }}">Xem tiếp Quy tắc 6 chiếc lọ <i class="bi bi-arrow-right ms-1"></i></a>
    </div>

</div>
@endsection
