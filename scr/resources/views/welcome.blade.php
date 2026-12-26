@extends('layouts.app')
@section('title', 'Trang chủ - CashFlow')
@section('content')
<style>
    .classic-dashboard { color:#14213d; }
    .classic-dashboard .summary-card { border:1px solid #e5e7eb; border-left-width:4px; border-radius:6px; background:#fff; }
    .classic-dashboard .summary-card.income { border-left-color:#198754; }
    .classic-dashboard .summary-card.expense { border-left-color:#ed4f7b; }
    .classic-dashboard .summary-card.balance { border-left-color:#ed4f7b; }
    .classic-dashboard .summary-title { color:#495057; font-size:.9rem; font-weight:700; text-transform:uppercase; }
    .classic-dashboard .summary-number { font-size:1.8rem; font-weight:700; }
    .classic-dashboard .summary-card.income .summary-number { color:#198754; }
    .classic-dashboard .summary-card.expense .summary-number { color:#ed4f7b; }
    .classic-dashboard .summary-card.balance .summary-number { color:#14213d; }
    .classic-dashboard .summary-icon { font-size:1.7rem; }
    .classic-dashboard .summary-card.income .summary-icon { color:#198754; }
    .classic-dashboard .summary-card.expense .summary-icon { color:#ed4f7b; }
    .classic-dashboard .summary-card.balance .summary-icon { color:#ed4f7b; }
    .classic-dashboard .summary-card.balance.balance-positive { border-left-color:#1565c0; }
    .classic-dashboard .summary-card.balance.balance-positive .summary-number,
    .classic-dashboard .summary-card.balance.balance-positive .summary-icon,
    .classic-dashboard .balance-positive-text { color:#1565c0 !important; }
    .classic-dashboard .summary-card.balance.balance-negative { border-left-color:#e53935; }
    .classic-dashboard .summary-card.balance.balance-negative .summary-number,
    .classic-dashboard .summary-card.balance.balance-negative .summary-icon,
    .classic-dashboard .balance-negative-text { color:#e53935 !important; }
    .classic-dashboard .dashboard-card { border:1px solid #e5e7eb; border-radius:6px; background:#fff; }
    .classic-dashboard .dashboard-card .card-header { background:#fff; border-bottom:1px solid #e5e7eb; color:#14213d; padding-left:20px; padding-right:20px; }
    .classic-dashboard .dashboard-card .card-header h6 { line-height:1.4; }
    .classic-dashboard .dashboard-card .card-body { padding:20px; }
    .classic-dashboard .transaction-row { border-bottom:1px solid #eef0f2; padding:.85rem 0; }
    .classic-dashboard .transaction-row:last-child { border-bottom:0; }
    .classic-dashboard .transaction-icon { width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:50%; }
    .classic-dashboard .transaction-row .text-success { color:#198754 !important; }
    .classic-dashboard .transaction-row .text-danger { color:#ed4f7b !important; }
    .classic-dashboard .transaction-icon.bg-success { background-color:rgba(25,135,84,.10) !important; }
    .classic-dashboard .transaction-icon.bg-danger { background-color:rgba(237,79,123,.10) !important; }
    .classic-dashboard .transaction-row > .flex-grow-1 { min-width:0; }
    .classic-dashboard .transaction-row .fw-bold.small { overflow-wrap:anywhere; }
    .classic-dashboard .dashboard-header h4 { line-height:1.25; }
    .classic-dashboard .dashboard-actions { flex:0 0 auto; }
    @media (max-width:600px) {
        .classic-dashboard .dashboard-header { display:block !important; margin-bottom:1.25rem !important; }
        .classic-dashboard .dashboard-header h4 { font-size:1.45rem; line-height:1.25; }
        .classic-dashboard .dashboard-header p { font-size:.95rem; line-height:1.4; }
        .classic-dashboard .dashboard-actions { display:grid !important; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.6rem !important; margin-top:1rem; }
        .classic-dashboard .dashboard-actions .btn { min-width:0; padding:.55rem .35rem; font-size:.82rem; white-space:nowrap; }
        .classic-dashboard .summary-number { font-size:1.35rem; }
        .classic-dashboard .dashboard-card .card-header { gap:10px; flex-wrap:wrap; }
        .classic-dashboard .dashboard-card .card-header h6 { font-size:.92rem; }
        .classic-dashboard .dashboard-card .card-body { padding:14px; }
        .classic-dashboard .transaction-row { align-items:flex-start !important; }
        .classic-dashboard .transaction-row > .text-end { flex:0 0 auto; max-width:42%; font-size:.82rem; }
    }
</style>

<div class="classic-dashboard pb-4">
    <div class="dashboard-header d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="fw-bold mb-1">Xin chào, {{ Auth::user()->name }}!</h4><p class="text-muted mb-0">Hôm nay bạn quản lý tài chính thế nào?</p></div>
        <div class="dashboard-actions d-flex gap-2"><a href="{{ route('incomes.create') }}" class="btn btn-outline-success fw-bold"><i class="bi bi-plus-lg me-1"></i>Thu nhập</a><a href="{{ route('expenses.create') }}" class="btn btn-outline-danger fw-bold"><i class="bi bi-dash-lg me-1"></i>Chi tiêu</a></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="summary-card income h-100 p-3"><div class="d-flex justify-content-between align-items-start"><div><div class="summary-title mb-2">Tổng thu nhập</div><div class="summary-number">{{ number_format($totalIncome) }} đ</div><small class="text-muted">Tổng các khoản thu</small></div><i class="bi bi-wallet2 summary-icon"></i></div></div></div>
        <div class="col-md-4"><div class="summary-card expense h-100 p-3"><div class="d-flex justify-content-between align-items-start"><div><div class="summary-title mb-2">Tổng chi tiêu</div><div class="summary-number">{{ number_format($totalExpense) }} đ</div><small class="text-muted">Tổng các khoản chi</small></div><i class="bi bi-bag-check summary-icon"></i></div></div></div>
        <div class="col-md-4"><div class="summary-card balance {{ $balance >= 0 ? 'balance-positive' : 'balance-negative' }} h-100 p-3"><div class="d-flex justify-content-between align-items-start"><div><div class="summary-title mb-2">Số dư hiện tại</div><div class="summary-number">{{ number_format($balance) }} đ</div><small class="{{ $balance >= 0 ? 'balance-positive-text' : 'balance-negative-text' }}"><i class="bi bi-check-circle {{ $balance >= 0 ? 'balance-positive-text' : 'balance-negative-text' }} me-1"></i>@if($balance >= 0) Tài chính ổn định @else Cảnh báo âm thu nhập @endif</small></div><i class="bi bi-piggy-bank summary-icon"></i></div></div></div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8"><div class="dashboard-card h-100"><div class="card-header d-flex justify-content-between align-items-center py-3"><h6 class="mb-0 fw-bold"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Dòng tiền tháng {{ date('m') }}</h6><a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-primary">Xem chi tiết</a></div><div class="card-body"><div style="height:320px"><canvas id="cashFlowChart"></canvas></div></div></div></div>
        <div class="col-lg-4"><div class="dashboard-card h-100"><div class="card-header d-flex justify-content-between align-items-center py-3"><h6 class="mb-0 fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Giao dịch mới nhất</h6><a href="{{ route('reports.index') }}" class="small text-primary text-decoration-none">Xem tất cả</a></div><div class="card-body px-3 py-2">
            @forelse($recentTransactions as $item)
                @php $isIncome=$item instanceof \App\Models\Income; $sign=$isIncome?'+':'-'; $color=$isIncome?'text-success':'text-danger'; @endphp
                <div class="transaction-row d-flex align-items-center gap-2"><div class="transaction-icon {{ $isIncome ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $color }}"><i class="bi {{ $isIncome ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }}"></i></div><div class="flex-grow-1"><div class="fw-bold small">{{ $item->description ?? $item->category->name }}</div><small class="text-muted">{{ $item->category->name ?? 'Khác' }} · {{ date('d/m/Y', strtotime($item->date)) }}</small><br><small class="text-muted">Thêm lúc: {{ $item->created_at ? date('H:i d/m/Y', strtotime($item->created_at)) : 'Chưa rõ' }}</small></div><div class="text-end fw-bold {{ $color }}">{{ $sign }}{{ number_format($item->amount) }} đ</div></div>
            @empty
                <div class="text-center text-muted py-5"><i class="bi bi-inbox fs-1 text-primary opacity-50"></i><p class="mt-2 mb-3">Chưa có giao dịch nào</p><a href="{{ route('incomes.create') }}" class="btn btn-sm btn-success">Thêm giao dịch</a></div>
            @endforelse
        </div></div></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){const ctx=document.getElementById('cashFlowChart');if(!ctx)return;new Chart(ctx,{type:'line',data:{labels:{!! json_encode($labels) !!},datasets:[{label:'Thu Nhập',data:{!! json_encode($dataIncome) !!},borderColor:'#198754',backgroundColor:'rgba(25,135,84,.08)',tension:.35,fill:true,pointRadius:2},{label:'Chi Tiêu',data:{!! json_encode($dataExpense) !!},borderColor:'#ed4f7b',backgroundColor:'rgba(237,79,123,.08)',tension:.35,fill:true,pointRadius:2}]},options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{position:'top'},tooltip:{callbacks:{label:function(context){return context.dataset.label+': '+new Intl.NumberFormat('vi-VN',{style:'currency',currency:'VND'}).format(context.parsed.y||0);}}}},scales:{y:{beginAtZero:true,grid:{borderDash:[3,4]}},x:{grid:{display:false}}}}});});
</script>
@endsection
