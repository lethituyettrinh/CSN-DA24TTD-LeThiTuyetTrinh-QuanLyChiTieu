@extends('layouts.app')
@section('title', 'Quy tắc 6 chiếc lọ')
@section('content')
<div class="tip-page">
    <section class="tip-hero">
        <div class="tip-eyebrow">MoneyFlow · Khung phân bổ tham khảo</div>
        <h1>Quy tắc 6 chiếc lọ</h1>
        <p>Chia thu nhập thành sáu nhóm mục tiêu để mỗi đồng tiền có một nhiệm vụ rõ ràng. Tỷ lệ dưới đây là mức phổ biến, không phải quy định cứng; hãy điều chỉnh theo hoàn cảnh của bạn.</p>
    </section>

    <div class="tip-grid">
        <article class="tip-card jar-card"><span class="tip-number">1</span><span class="jar-percent">55%</span><h3>NEC · Chi tiêu thiết yếu</h3><p>Ăn uống, nhà ở, điện nước, đi lại, hóa đơn và các nhu cầu bắt buộc hằng tháng.</p></article>
        <article class="tip-card jar-card"><span class="tip-number">2</span><span class="jar-percent">10%</span><h3>FFA · Tự do tài chính</h3><p>Dành cho khoản tích lũy hoặc đầu tư dài hạn nhằm xây dựng tài sản và giảm phụ thuộc vào một nguồn thu nhập.</p></article>
        <article class="tip-card jar-card"><span class="tip-number">3</span><span class="jar-percent">10%</span><h3>LTSS · Tiết kiệm dài hạn</h3><p>Chuẩn bị cho mục tiêu lớn như mua xe, học tập, du lịch, lập gia đình hoặc các khoản chi dự kiến trong tương lai.</p></article>
        <article class="tip-card jar-card"><span class="tip-number">4</span><span class="jar-percent">10%</span><h3>EDU · Giáo dục</h3><p>Đầu tư cho sách, khóa học, kỹ năng và những hoạt động giúp nâng cao năng lực cá nhân.</p></article>
        <article class="tip-card jar-card"><span class="tip-number">5</span><span class="jar-percent">10%</span><h3>PLAY · Hưởng thụ</h3><p>Khoản chi để tận hưởng cuộc sống như ăn ngoài, giải trí hoặc mua sắm có kế hoạch, không tạo cảm giác quá thắt chặt.</p></article>
        <article class="tip-card jar-card"><span class="tip-number">6</span><span class="jar-percent">5%</span><h3>GIVE · Cho đi</h3><p>Dành cho gia đình, hoạt động cộng đồng, từ thiện hoặc những đóng góp mang lại giá trị cho người khác.</p></article>
    </div>

    <div class="jar-example"><strong>Ví dụ với thu nhập 10.000.000 đ/tháng:</strong> 5.500.000 đ cho thiết yếu; 1.000.000 đ cho mỗi hũ Tự do tài chính, Tiết kiệm dài hạn, Giáo dục và Hưởng thụ; 500.000 đ cho Cho đi.</div>
    <div class="tip-note"><strong>Cách áp dụng linh hoạt:</strong> nếu chi phí thiết yếu đang cao, hãy bắt đầu từ tỷ lệ nhỏ hơn và tăng dần. Điều quan trọng là ghi chép, phân loại và rà soát đều đặn trong MoneyFlow thay vì cố giữ một tỷ lệ bất khả thi.</div>

    <div class="tip-actions">
        <a class="tip-back" href="{{ route('tips.saving') }}"><i class="bi bi-arrow-left me-1"></i>Quay lại mẹo tiết kiệm</a>
        <a class="btn btn-primary fw-bold" href="{{ url('/') }}">Về Dashboard <i class="bi bi-house ms-1"></i></a>
    </div>

</div>
@endsection
