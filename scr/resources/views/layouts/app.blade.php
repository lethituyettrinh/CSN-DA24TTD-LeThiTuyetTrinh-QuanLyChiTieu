<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CashFlow - Quản lý Thu Chi')</title>
    <link rel="icon" href="{{ asset('images/moneyflow-logo.jpg') }}" type="image/jpeg">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="{{ asset('js/chart.min.js') }}"></script>
    <style>
        :root { --cf-pink:#ed4f7b; --cf-pink-dark:#d93662; --cf-pink-soft:#fff1f5; --cf-ink:#14213d; --cf-muted:#69758b; --cf-bg:#fffdf7; --cf-green:#198754; --cf-green-dark:#146c43; --cf-green-soft:#d1e7dd; --cf-red:#ed4f7b; --bs-danger:#ed4f7b; --bs-danger-rgb:237,79,123; }
        * { box-sizing:border-box; }
        body { margin:0; color:var(--cf-ink); background:var(--cf-bg); font-family:'Nunito',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif; }
        h1,h2,h3,h4,h5,h6 { font-weight:800; }
        .app-sidebar { position:fixed; inset:0 auto 0 0; z-index:1030; width:208px; padding:28px 15px 22px; background:#fff; border-right:1px solid #f1e8ed; display:flex; flex-direction:column; }
        .brand { display:flex; align-items:center; justify-content:center; padding:0 8px 28px; text-decoration:none; }
        .brand-logo { display:block; width:168px; height:82px; object-fit:contain; object-position:center; }
        .sidebar-nav { display:flex; flex:1; flex-direction:column; gap:5px; }
        .sidebar-nav-spacer { flex:1; min-height:18px; }
        .sidebar-nav-divider { height:1px; margin:18px 9px 12px; background:#f0e8ed; }
        .sidebar-logout-form { margin:0; }
        .sidebar-link { display:flex; align-items:center; gap:14px; padding:12px 14px; color:#687184; border-left:3px solid transparent; border-radius:8px; font-weight:700; text-decoration:none; transition:background .15s,color .15s; }
        .sidebar-link i { width:22px; font-size:1.15rem; text-align:center; }
        .sidebar-link:hover { color:var(--cf-pink); background:#fff6f8; }
        .sidebar-link.active { color:var(--cf-pink); background:#ffeaf1; border-left-color:var(--cf-pink); }
        .sidebar-link.active.income-active { color:var(--cf-green); background:var(--cf-green-soft); border-left-color:var(--cf-green); }
        .sidebar-separator { height:1px; margin:25px 9px; background:#f0e8ed; }
        .sidebar-bottom { margin-top:auto; }
        .app-shell { min-height:100vh; margin-left:208px; display:flex; flex-direction:column; }
        .app-topbar { min-height:82px; display:flex; align-items:center; justify-content:space-between; gap:22px; padding:16px 38px; background:rgba(255,255,255,.88); border-bottom:1px solid #f4eaf0; }
        .search-box { position:relative; width:min(680px,58vw); display:flex; align-items:center; gap:10px; padding:11px 16px; color:#8c94a4; background:#f7f5f7; border:1px solid #ece8ed; border-radius:28px; }
        .search-box input { width:100%; border:0; outline:0; background:transparent; color:var(--cf-ink); }
        .search-suggestions { position:absolute; top:calc(100% + 8px); left:0; right:0; display:none; overflow:hidden; background:#fff; border:1px solid #eee8ed; border-radius:12px; box-shadow:0 12px 28px rgba(20,33,61,.15); z-index:2100; }
        .search-suggestions.show { display:block; }
        .search-suggestion-heading { padding:10px 14px 6px; color:#8790a0; font-size:.75rem; font-weight:800; text-transform:uppercase; }
        .search-suggestion-item { display:flex; align-items:center; gap:10px; padding:9px 14px; color:var(--cf-ink); text-decoration:none; }
        .search-suggestion-item:hover { background:var(--cf-pink-soft); color:var(--cf-pink-dark); }
        .search-suggestion-icon { width:28px; height:28px; display:flex; align-items:center; justify-content:center; flex:0 0 28px; border-radius:50%; background:#f8eef2; color:var(--cf-pink); }
        .search-suggestion-meta { display:block; color:#8991a0; font-size:.75rem; }
        .search-suggestion-empty { padding:14px; color:#8991a0; font-size:.9rem; }
        .topbar-actions { display:flex; align-items:center; gap:18px; }
        .notification-wrap { position:relative; }
        .notification-button { position:relative; color:#687184; font-size:1.25rem; border:0; background:transparent; padding:0; }
        .notification-button.notification-alert { display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; color:#fff; background:var(--cf-pink); border-radius:50%; box-shadow:0 5px 12px rgba(237,79,123,.25); }
        .notification-dot { position:absolute; top:-2px; right:-3px; width:8px; height:8px; background:#dc3545; border:2px solid #fff; border-radius:50%; }
        .notification-panel { position:absolute; top:calc(100% + 14px); right:-8px; z-index:2100; width:min(340px, calc(100vw - 32px)); padding:16px 18px; color:var(--cf-pink-dark); background:#fff5f8; border:1px solid #f3bfd0; border-radius:14px; box-shadow:0 14px 30px rgba(20,33,61,.16); font-weight:700; line-height:1.5; }
        .notification-panel::before { content:""; position:absolute; top:-7px; right:16px; width:12px; height:12px; background:#fff5f8; border-left:1px solid #f3bfd0; border-top:1px solid #f3bfd0; transform:rotate(45deg); }
        .account-link { display:flex; align-items:center; gap:9px; color:var(--cf-ink); text-decoration:none; font-weight:800; }
        .avatar { width:38px; height:38px; display:flex; align-items:center; justify-content:center; color:#fff; background:var(--cf-pink); border-radius:50%; overflow:hidden; flex:0 0 38px; }
        .avatar img { width:100%; height:100%; object-fit:cover; display:block; }
        .app-content { flex:1; display:flex; flex-direction:column; max-width:1480px; width:100%; min-height:calc(100vh - 82px); margin:0 auto; padding:28px 38px 36px; }
        .guest-shell { min-height:100vh; background:var(--cf-bg); }
        .guest-shell .app-content { max-width:1140px; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .guest-shell .app-content > .row { width:100%; margin-left:0; margin-right:0; }
        .guest-shell .card { width:calc(100% + 60px); margin-left:-30px; }
        .alert { border-radius:8px; }
        .app-notification { position:fixed; top:98px; right:28px; z-index:2000; width:min(460px, calc(100vw - 32px)); margin:0; box-shadow:0 12px 30px rgba(20,33,61,.16); }
        .app-notification.alert { border-width:1px; }
        .text-primary { color:var(--cf-pink) !important; }
        .bg-primary { background-color:var(--cf-pink) !important; }
        .text-success { color:var(--cf-green) !important; }
        .bg-success { background-color:rgba(25,135,84,var(--bs-bg-opacity,1)) !important; }
        .border-success { border-color:rgba(25,135,84,var(--bs-border-opacity,1)) !important; }
        .text-danger { color:var(--cf-pink) !important; }
        .bg-danger { background-color:rgba(237,79,123,var(--bs-bg-opacity,1)) !important; }
        .border-danger { border-color:rgba(237,79,123,var(--bs-border-opacity,1)) !important; }
        .alert-danger { --bs-alert-color:#b32655; --bs-alert-bg:#fff1f5; --bs-alert-border-color:#f5bfd0; }
        .btn-primary { --bs-btn-bg:var(--cf-pink); --bs-btn-border-color:var(--cf-pink); --bs-btn-hover-bg:var(--cf-pink-dark); --bs-btn-hover-border-color:var(--cf-pink-dark); }
        .btn-outline-primary { --bs-btn-color:var(--cf-pink); --bs-btn-border-color:var(--cf-pink); --bs-btn-hover-bg:var(--cf-pink); --bs-btn-hover-border-color:var(--cf-pink); }
        .btn-success { --bs-btn-bg:var(--cf-green); --bs-btn-border-color:var(--cf-green); --bs-btn-hover-bg:var(--cf-green-dark); --bs-btn-hover-border-color:var(--cf-green-dark); }
        .btn-outline-success { --bs-btn-color:var(--cf-green); --bs-btn-border-color:var(--cf-green); --bs-btn-hover-bg:var(--cf-green); --bs-btn-hover-border-color:var(--cf-green); }
        .btn-danger { --bs-btn-bg:var(--cf-pink); --bs-btn-border-color:var(--cf-pink); --bs-btn-hover-bg:var(--cf-pink-dark); --bs-btn-hover-border-color:var(--cf-pink-dark); }
        .btn-outline-danger { --bs-btn-color:var(--cf-pink); --bs-btn-border-color:var(--cf-pink); --bs-btn-hover-bg:var(--cf-pink); --bs-btn-hover-border-color:var(--cf-pink); --bs-btn-active-color:#fff; --bs-btn-active-bg:var(--cf-pink); --bs-btn-active-border-color:var(--cf-pink); }
        .category-expense-toggle:hover { color:#fff; background-color:var(--cf-pink); border-color:var(--cf-pink); }
        .nav-tabs .nav-link#expense-tab.active { color:#fff !important; background:var(--cf-pink); border-color:var(--cf-pink); }
        .nav-tabs .nav-link#income-tab.active { color:#fff !important; background:var(--cf-green); border-color:var(--cf-green); }
        .nav-tabs .nav-link:focus { box-shadow:none; outline:0; }
        .category-list-card { border-radius:18px; }
        .category-tabs-header { min-height:62px; }
        .category-list-body { border-top:1px solid #f1e8ed; }
        .category-delete-button,.transaction-delete-button,.category-delete-cancel { color:var(--cf-pink); background:#fff; border:1px solid var(--cf-pink); }
        .category-delete-button:hover,.transaction-delete-button:hover,.category-delete-cancel:hover { color:#fff; background:var(--cf-pink); border-color:var(--cf-pink); }
        .category-delete-dialog { background:#fff5f8; border:1px solid #f3bfd0; border-radius:18px; box-shadow:0 18px 45px rgba(20,33,61,.18); }
        .category-delete-dialog .modal-title { color:var(--cf-ink); }
        .category-delete-confirm { color:#fff; background:var(--cf-pink); border:1px solid var(--cf-pink); }
        .category-delete-confirm:hover { color:#fff; background:var(--cf-pink-dark); border-color:var(--cf-pink-dark); }
        .income-edit-button,.income-delete-button { color:var(--cf-green); background:#fff; border:1px solid var(--cf-green); }
        .income-edit-button:hover,.income-delete-button:hover { color:#fff; background:var(--cf-green); border-color:var(--cf-green); }
        .income-delete-dialog { background:#f1fbf5; border-color:#a8d9bf; }
        .income-delete-dialog .category-delete-cancel { color:var(--cf-green-dark); border-color:var(--cf-green); }
        .income-delete-dialog .category-delete-cancel:hover { color:#fff; background:var(--cf-green); }
        .income-delete-dialog .category-delete-confirm { background:var(--cf-green); border-color:var(--cf-green); }
        .income-delete-dialog .category-delete-confirm:hover { background:var(--cf-green-dark); border-color:var(--cf-green-dark); }
        .income-category-action { color:var(--cf-green); background:#fff; border:1px solid var(--cf-green); }
        .income-category-action:hover { color:#fff; background:var(--cf-green); border-color:var(--cf-green); }
        .expense-category-action { color:var(--cf-pink); background:#fff; border:1px solid var(--cf-pink); }
        .expense-category-action:hover { color:#fff; background:var(--cf-pink); border-color:var(--cf-pink); }
        .card { border-color:#eee8ed; }
        .site-footer-card { display:flex; align-items:center; justify-content:space-between; gap:24px; margin-top:auto; padding:22px 26px; background:#fff; border:1px solid #f1dce4; border-radius:18px; box-shadow:0 10px 24px rgba(20,33,61,.07); }
        .site-footer-brand { display:flex; align-items:center; gap:18px; min-width:0; }
        .site-footer-logo { width:136px; height:66px; object-fit:contain; flex:0 0 136px; }
        .site-footer-title { color:var(--cf-ink); font-weight:900; font-size:1rem; }
        .site-footer-email { display:inline-block; margin-top:5px; color:var(--cf-muted); text-decoration:none; font-size:.92rem; }
        .site-footer-email:hover { color:var(--cf-pink); }
        .site-footer-links { display:flex; align-items:center; justify-content:flex-end; gap:10px; flex-wrap:wrap; }
        .site-footer-link { display:inline-flex; align-items:center; gap:8px; min-height:44px; padding:10px 15px; border:1px solid #f3bfd0; border-radius:12px; color:var(--cf-pink-dark); background:#fff7f9; text-decoration:none; font-weight:800; transition:background .15s,color .15s,transform .15s; }
        .site-footer-link:hover { color:#fff; background:var(--cf-pink); transform:translateY(-1px); }
        .site-footer-card.income-footer { border-color:#abd9c1; background:#fff; }
        .site-footer-card.income-footer .site-footer-link { border-color:#a8d9bf; color:var(--cf-green-dark); background:#f1fbf5; }
        .site-footer-card.income-footer .site-footer-link:hover { color:#fff; background:var(--cf-green); }
        .site-footer-card.income-footer .site-footer-email:hover { color:var(--cf-green-dark); }
        .tip-page { max-width:1100px; margin:0 auto; }
        .tip-hero { padding:30px 34px; border-radius:24px; color:#fff; background:linear-gradient(135deg,#ed4f7b,#d93662); box-shadow:0 12px 26px rgba(217,54,98,.20); }
        .tip-eyebrow { color:#ffe3ed; font-size:.78rem; font-weight:900; letter-spacing:1.5px; text-transform:uppercase; }
        .tip-hero h1 { margin:8px 0 10px; font-size:2rem; }
        .tip-hero p { max-width:780px; margin:0; color:#fff7f9; font-size:1.05rem; }
        .tip-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; margin-top:20px; }
        .tip-card { height:100%; padding:22px; background:#fff; border:1px solid #e9edf3; border-radius:18px; box-shadow:0 8px 20px rgba(20,33,61,.06); }
        .tip-card h3 { margin:0 0 8px; color:var(--cf-ink); font-size:1.08rem; }
        .tip-card p,.tip-card li { color:#526176; line-height:1.65; }
        .tip-card ul { margin:0; padding-left:20px; }
        .tip-number { display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; margin-bottom:12px; border-radius:50%; color:#fff; background:var(--cf-pink); font-weight:900; }
        .tip-note { margin-top:20px; padding:18px 20px; border-left:4px solid var(--cf-pink); border-radius:12px; background:var(--cf-pink-soft); color:var(--cf-pink-dark); }
        .tip-actions { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-top:22px; }
        .tip-back { color:var(--cf-muted); text-decoration:none; font-weight:800; }
        .tip-back:hover { color:var(--cf-pink); }
        .jar-card { position:relative; overflow:hidden; }
        .jar-card strong { color:var(--cf-pink-dark); }
        .jar-percent { position:absolute; top:18px; right:18px; color:var(--cf-pink); font-size:1.3rem; font-weight:900; }
        .jar-example { margin-top:20px; padding:18px 20px; border-radius:14px; background:#f7f8fb; }
        .tip-source { margin-top:22px; color:#7b8798; font-size:.85rem; line-height:1.6; }
        .tip-source a { color:#416b9c; }
        .transaction-index-page .table th,
        .transaction-index-page .table td { vertical-align:middle; }
        .transaction-index-page .table th { white-space:nowrap; }
        .transaction-index-page .table td:nth-child(2),
        .transaction-index-page .table td:nth-child(4),
        .transaction-index-page .table td:nth-child(5) { white-space:nowrap; }
        @media (max-width:900px) { .app-sidebar{width:78px;padding:22px 10px;} .app-shell{margin-left:78px;} .brand{padding:0 0 28px;} .brand-logo{width:58px;height:58px;} .sidebar-link span{display:none;} .sidebar-link{justify-content:center;padding:13px 8px;} .app-topbar{padding:14px 20px;} .app-content{padding:24px 20px;} }
        @media (max-width:600px) {
            .app-sidebar { position:static; width:100%; height:auto; display:block; padding:10px 14px; }
            .app-shell { margin-left:0; }
            .brand { justify-content:flex-start; padding:0 8px 10px; }
            .brand-logo { width:145px; height:68px; }
            .sidebar-nav { flex:0 0 auto; flex-direction:row; overflow-x:auto; scrollbar-width:none; }
            .sidebar-nav::-webkit-scrollbar { display:none; }
            .sidebar-nav-spacer { display:none; }
            .sidebar-nav-divider { width:1px; height:44px; flex:0 0 1px; margin:5px 3px; }
            .sidebar-link { min-width:76px; justify-content:center; flex-direction:column; gap:4px; padding:8px 7px; font-size:.68rem; line-height:1.1; }
            .sidebar-link i { width:auto; font-size:1.15rem; }
            .sidebar-link span { display:block; white-space:nowrap; }
            .sidebar-logout-form { display:flex; flex:0 0 auto; }
            .sidebar-logout-form .sidebar-link { width:auto !important; }
            .sidebar-bottom { display:none; }
            .app-topbar { flex-wrap:nowrap; gap:9px; padding:12px 14px; }
            .search-box { width:100%; flex:1 1 auto; }
            .topbar-actions { position:absolute !important; top:10px; right:14px; z-index:3000; display:flex; width:auto; justify-content:flex-end; gap:12px; padding-right:0; pointer-events:auto; }
            .account-link { min-height:38px; }
            .app-content { min-width:0; padding:18px 14px 24px; overflow-x:hidden; }
            .app-content .row > * { min-width:0; }
            .table-responsive { -webkit-overflow-scrolling:touch; }
            .table-responsive > .table { min-width:640px; }
            .nav-tabs { flex-wrap:nowrap; overflow-x:auto; scrollbar-width:none; }
            .nav-tabs::-webkit-scrollbar { display:none; }
            .guest-shell .card { width:100%; margin-left:0; }
            .guest-shell .card-body { padding:1.5rem !important; }
            .app-notification { top:116px; right:16px; width:calc(100vw - 32px); }
            .transaction-index-page .card-body { padding:.8rem !important; }
            .transaction-index-page h5 { font-size:1rem; }
            .transaction-index-page .col-12.col-md-9 > .d-flex { display:grid !important; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.5rem !important; justify-content:stretch !important; }
            .transaction-index-page .col-12.col-md-9 select { width:100% !important; max-width:none !important; min-width:0; font-size:.78rem; }
            .transaction-index-page .col-12.col-md-9 select[name="category_id"] { grid-column:1 / -1; }
            .transaction-index-page .col-12.col-md-9 .btn { width:100%; min-width:0; margin-left:0 !important; padding:.45rem .5rem; font-size:.76rem; white-space:nowrap; }
            .transaction-index-page .col-12.col-md-9 .btn-success,
            .transaction-index-page .col-12.col-md-9 .btn-danger { grid-column:1 / -1; }
            .transaction-index-page .alert { align-items:flex-start !important; flex-direction:column; gap:.25rem; padding:.75rem .9rem; font-size:.82rem; line-height:1.35; }
            .transaction-index-page .alert .fs-4 { align-self:flex-end; font-size:1.15rem !important; white-space:nowrap; }
            .transaction-index-page .table { font-size:.78rem; }
            .transaction-index-page .table th { font-size:.66rem !important; }
            .transaction-index-page .table td.text-muted.small { font-size:.72rem !important; }
            .transaction-index-page .table td.text-end.fw-bold { font-size:.78rem !important; }
        }
        @media (max-width:900px) { .site-footer-card{align-items:flex-start; flex-direction:column;} .site-footer-links{justify-content:flex-start;} }
        @media (max-width:600px) { .site-footer-card{padding:18px;} .site-footer-brand{align-items:flex-start;} .site-footer-logo{width:112px;height:54px;flex-basis:112px;} .site-footer-links{width:100%; flex-direction:column; align-items:stretch;} .site-footer-link{justify-content:center;} .tip-hero{padding:24px 20px;} .tip-grid{grid-template-columns:1fr;} .tip-actions{align-items:stretch; flex-direction:column;} }
    </style>
</head>
<body>
@auth
    @php
        $todayIncome = Auth::user()->incomes()->whereDate('date', today())->sum('amount');
        $todayExpense = Auth::user()->expenses()->whereDate('date', today())->sum('amount');
        $hasDailySpendingAlert = $todayExpense > $todayIncome;
    @endphp
    <aside class="app-sidebar">
        <a class="brand" href="{{ url('/') }}">
            <img class="brand-logo" src="{{ asset('images/moneyflow-logo.jpg') }}" alt="MoneyFlow - Quản lý chi tiêu">
        </a>
        <nav class="sidebar-nav">
            <a class="sidebar-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}"><i class="bi bi-house-door-fill"></i><span>Trang chủ</span></a>
            <a class="sidebar-link {{ request()->is('incomes*') ? 'active income-active' : '' }}" href="{{ url('/incomes') }}"><i class="bi bi-wallet2"></i><span>Thu nhập</span></a>
            <a class="sidebar-link {{ request()->is('expenses*') ? 'active' : '' }}" href="{{ url('/expenses') }}"><i class="bi bi-credit-card"></i><span>Chi tiêu</span></a>
            <a class="sidebar-link {{ request()->is('categories*') ? 'active' : '' }}" href="{{ url('/categories') }}"><i class="bi bi-list-ul"></i><span>Danh mục</span></a>
            <a class="sidebar-link {{ request()->is('reports*') ? 'active' : '' }}" href="{{ url('/reports') }}"><i class="bi bi-bar-chart"></i><span>Báo cáo</span></a>
            <div class="sidebar-nav-spacer"></div>
            <div class="sidebar-nav-divider" aria-hidden="true"></div>
            <a class="sidebar-link {{ request()->is('profile*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="bi bi-gear"></i><span>Cài đặt</span></a>
            <form class="sidebar-logout-form" method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="sidebar-link w-100 border-0 bg-transparent"><i class="bi bi-box-arrow-right"></i><span>Đăng xuất</span></button></form>
        </nav>
    </aside>
    <div class="app-shell">
        <header class="app-topbar"><form class="search-box" method="GET" action="{{ route('search') }}" id="quick-search-form"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm kiếm giao dịch..." aria-label="Tìm kiếm giao dịch" autocomplete="off"><button type="submit" class="d-none"></button><div class="search-suggestions" id="search-suggestions" role="listbox"></div></form><div class="topbar-actions"><div class="notification-wrap"><button type="button" class="notification-button {{ $hasDailySpendingAlert ? 'notification-alert' : '' }}" id="notification-button" aria-expanded="false" aria-controls="daily-spending-notification"><i class="bi bi-bell"></i>@if($hasDailySpendingAlert)<span class="notification-dot"></span>@endif</button>@if($hasDailySpendingAlert)<div class="notification-panel d-none" id="daily-spending-notification" role="status">Bạn đã chi tiêu vượt mức thu nhập ngày hôm nay.</div>@endif</div><a href="{{ route('profile.edit') }}" class="account-link"><span class="avatar">@if(Auth::user()->avatar)<img src="{{ asset('storage/'.Auth::user()->avatar) }}" alt="Ảnh đại diện">@else{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}@endif</span><span class="d-none d-md-inline">{{ Auth::user()->name }}</span><i class="bi bi-chevron-down small"></i></a></div></header>
@else
    <div class="guest-shell">
@endauth
        <main class="app-content">
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show app-notification auto-dismiss-alert" role="alert"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('error'))<div class="alert alert-danger alert-dismissible fade show app-notification auto-dismiss-alert" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if($errors->any())<div class="alert alert-danger alert-dismissible fade show app-notification auto-dismiss-alert" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i><ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @yield('content')
            @auth
                <footer class="site-footer-card {{ request()->is('incomes*') ? 'income-footer' : '' }}" aria-label="Thông tin và hướng dẫn tài chính">
                    <div class="site-footer-brand">
                        <img class="site-footer-logo" src="{{ asset('images/moneyflow-logo.jpg') }}" alt="MoneyFlow - Quản lý chi tiêu">
                        <div>
                            <div class="site-footer-title">MoneyFlow · Quản lý chi tiêu cá nhân</div>
                            <a class="site-footer-email" href="mailto:lethituyettrinh100305@gmail.com">lethituyettrinh100305@gmail.com</a>
                        </div>
                    </div>
                    <div class="site-footer-links">
                        <a class="site-footer-link" href="{{ route('tips.saving') }}"><i class="bi bi-piggy-bank"></i>Tham khảo cách tiết kiệm chi tiêu</a>
                        <a class="site-footer-link" href="{{ route('tips.six-jars') }}"><i class="bi bi-diagram-3"></i>Quy tắc 6 chiếc lọ</a>
                    </div>
                </footer>
            @endauth
        </main>
    </div>
    <div class="modal fade" id="transactionDeleteModal" tabindex="-1" aria-labelledby="transactionDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content category-delete-dialog {{ request()->is('incomes*') ? 'income-delete-dialog' : '' }}">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="transactionDeleteModalLabel">Xác nhận xóa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body pt-2">Bạn có chắc chắn muốn xóa khoản này không?</div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn category-delete-cancel" data-bs-dismiss="modal">Hủy</button>
                    <button type="button" class="btn category-delete-confirm" id="confirmTransactionDelete">Xóa</button>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notificationButton = document.getElementById('notification-button');
            const dailyNotification = document.getElementById('daily-spending-notification');
            if (notificationButton && dailyNotification) {
                notificationButton.addEventListener('click', function () {
                    const isHidden = dailyNotification.classList.toggle('d-none');
                    notificationButton.setAttribute('aria-expanded', String(!isHidden));
                });
                document.addEventListener('click', function (event) {
                    if (!event.target.closest('.notification-wrap')) {
                        dailyNotification.classList.add('d-none');
                        notificationButton.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            const transactionDeleteModalElement = document.getElementById('transactionDeleteModal');
            const confirmTransactionDelete = document.getElementById('confirmTransactionDelete');
            let pendingTransactionDeleteForm = null;
            if (transactionDeleteModalElement && confirmTransactionDelete && typeof bootstrap !== 'undefined') {
                const transactionDeleteModal = new bootstrap.Modal(transactionDeleteModalElement);
                document.querySelectorAll('.transaction-delete-button').forEach(function (button) {
                    button.addEventListener('click', function () {
                        pendingTransactionDeleteForm = button.closest('form');
                        transactionDeleteModal.show();
                    });
                });
                confirmTransactionDelete.addEventListener('click', function () {
                    if (pendingTransactionDeleteForm) pendingTransactionDeleteForm.submit();
                });
            }

            document.querySelectorAll('.auto-dismiss-alert').forEach(function (alert) {
                setTimeout(function () {
                    alert.classList.remove('show');
                    setTimeout(function () { alert.remove(); }, 250);
                }, 3000);
            });

            const form = document.getElementById('quick-search-form');
            const input = form ? form.querySelector('input[name="q"]') : null;
            const box = document.getElementById('search-suggestions');
            let timer;
            let controller;

            function hideSuggestions() {
                if (box) {
                    box.classList.remove('show');
                    box.innerHTML = '';
                }
            }

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (char) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char];
                });
            }

            function renderSuggestions(data) {
                if (!box) return;
                const categories = data.categories || [];
                const transactions = data.transactions || [];
                if (!categories.length && !transactions.length) {
                    box.innerHTML = '<div class="search-suggestion-empty">Không tìm thấy kết quả phù hợp.</div>';
                    box.classList.add('show');
                    return;
                }
                let html = '';
                if (categories.length) {
                    html += '<div class="search-suggestion-heading">Danh mục</div>';
                    html += categories.map(item => '<a class="search-suggestion-item" href="' + encodeURI(item.url) + '"><span class="search-suggestion-icon"><i class="bi bi-tag"></i></span><span><strong>' + escapeHtml(item.name) + '</strong><span class="search-suggestion-meta">' + escapeHtml(item.type) + '</span></span></a>').join('');
                }
                if (transactions.length) {
                    html += '<div class="search-suggestion-heading">Giao dịch</div>';
                    html += transactions.map(item => '<a class="search-suggestion-item" href="' + encodeURI(item.url) + '"><span class="search-suggestion-icon"><i class="bi bi-arrow-left-right"></i></span><span><strong>' + escapeHtml(item.title) + '</strong><span class="search-suggestion-meta">' + escapeHtml(item.type) + ' · ' + escapeHtml(item.category) + ' · ' + escapeHtml(item.amount) + '</span></span></a>').join('');
                }
                html += '<a class="search-suggestion-item border-top justify-content-center fw-bold" href="' + form.action + '?q=' + encodeURIComponent(input.value.trim()) + '">Xem tất cả kết quả</a>';
                box.innerHTML = html;
                box.classList.add('show');
            }

            if (form && input && box) {
                input.addEventListener('input', function () {
                    clearTimeout(timer);
                    const value = input.value.trim();
                    if (!value) { hideSuggestions(); return; }
                    timer = setTimeout(function () {
                        if (controller) controller.abort();
                        controller = new AbortController();
                        fetch('{{ route('search.suggestions') }}?q=' + encodeURIComponent(value), { headers: { 'Accept': 'application/json' }, signal: controller.signal })
                            .then(response => response.ok ? response.json() : Promise.reject())
                            .then(renderSuggestions)
                            .catch(error => { if (error.name !== 'AbortError') hideSuggestions(); });
                    }, 250);
                });
                document.addEventListener('click', function (event) {
                    if (!form.contains(event.target)) hideSuggestions();
                });
                input.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') hideSuggestions();
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
