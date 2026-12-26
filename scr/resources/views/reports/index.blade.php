@extends('layouts.app')
@section('title', 'Báo cáo Chi tiết')

@section('content')
<style>
    .report-balance-positive { color:#1565c0 !important; }
    .report-balance-negative { color:#e53935 !important; }
    .report-balance-positive-border { border-color:#1565c0 !important; }
    .report-balance-negative-border { border-color:#e53935 !important; }
    .report-balance-number { color:#14213d !important; }
    @media (max-width:600px) {
        #chartTab { flex-wrap:wrap; gap:6px; }
        #chartTab .nav-link { padding:.45rem .65rem; font-size:.82rem; }
        .report-balance-number { font-size:1.35rem; }
    }
</style>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-body py-3">
                <div class="row g-3 align-items-center justify-content-between">
                    <div class="col-12 col-md-auto text-center text-md-start">
                        <h5 class="m-0 fw-bold text-primary"><i class="bi bi-bar-chart-steps"></i> Báo Cáo Tài Chính</h5>
                    </div>
                    
                    <div class="col-12 col-md-auto">
                        <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-center justify-content-center">
    
                            <div class="col-6 col-md-auto">
                                <select name="type" onchange="this.form.submit()" class="form-select form-select-sm shadow-none fw-bold {{ $type == 'income' ? 'text-success border-success' : 'text-danger border-danger' }}">
                                    <option value="expense" {{ $type == 'expense' ? 'selected' : '' }}>🔴 Xem Chi</option>
                                    <option value="income" {{ $type == 'income' ? 'selected' : '' }}>🟢 Xem Thu</option>
                                </select>
                    </div>

                    <div class="col-3 col-md-auto">
                        <select name="month" onchange="this.form.submit()" class="form-select form-select-sm shadow-none border-secondary">
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>T{{ $m }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-3 col-md-auto">
                        <select name="year" onchange="this.form.submit()" class="form-select form-select-sm shadow-none border-secondary">
                            @for($y=date('Y'); $y>=2020; $y--)
                                <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

    <!-- <div class="col-12 col-md-auto d-grid">
        <button type="submit" class="btn btn-sm btn-secondary fw-bold"><i class="bi bi-search"></i> Xem</button>
    </div> -->
</form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm border-start border-success border-5 h-100">
            <div class="card-body d-flex justify-content-between align-items-center d-md-block">
                <div>
                    <div class="text-success small fw-bold text-uppercase">Thu Nhập</div>
                    <h3 class="fw-bold mb-0 text-dark">+{{ number_format($totalIncome) }} đ</h3>
                </div>
                <i class="bi bi-arrow-down-left-circle fs-1 text-success opacity-25 d-md-none"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm border-start border-danger border-5 h-100">
            <div class="card-body d-flex justify-content-between align-items-center d-md-block">
                <div>
                    <div class="text-danger small fw-bold text-uppercase">Chi Tiêu</div>
                    <h3 class="fw-bold mb-0 text-dark">-{{ number_format($totalExpense) }} đ</h3>
                </div>
                <i class="bi bi-arrow-up-right-circle fs-1 text-danger opacity-25 d-md-none"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm border-start {{ $balance >= 0 ? 'report-balance-positive-border' : 'report-balance-negative-border' }} border-5 h-100">
            <div class="card-body d-flex justify-content-between align-items-center d-md-block">
                <div>
                    <div class="{{ $balance >= 0 ? 'report-balance-positive' : 'report-balance-negative' }} small fw-bold text-uppercase">Thực Dư</div>
                    <h3 class="report-balance-number fw-bold mb-0">{{ number_format($balance) }} đ</h3>
                </div>
                <i class="bi bi-wallet2 fs-1 {{ $balance >= 0 ? 'report-balance-positive' : 'report-balance-negative' }} opacity-25 d-md-none"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow border-0 h-100">
            <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 py-3">
                <span class="fw-bold text-nowrap"><i class="bi bi-graph-up"></i> Phân tích </span>
                
                <ul class="nav nav-pills card-header-pills w-100 w-md-auto justify-content-center" id="chartTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active btn-sm" id="pie-tab" data-bs-toggle="tab" data-bs-target="#pie-content" type="button">
                            <i class="bi bi-pie-chart-fill"></i> Cơ cấu
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn-sm" id="line-tab" data-bs-toggle="tab" data-bs-target="#line-content" type="button">
                            <i class="bi bi-graph-up-arrow"></i> Xu hướng
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn-sm" id="bar-tab" data-bs-toggle="tab" data-bs-target="#bar-content" type="button">
                            <i class="bi bi-bar-chart-fill"></i> So sánh
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body">
                <div class="tab-content" id="chartTabContent">
                    <div class="tab-pane fade show active" id="pie-content" role="tabpanel">
                        <div class="position-relative" style="height: 300px; width: 100%;">
                            @if(count($chartPieData) > 0)
                                <canvas id="pieChart"></canvas>
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                    Chưa có dữ liệu.
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="line-content" role="tabpanel">
                        <div class="position-relative" style="height: 300px; width: 100%;">
                            <canvas id="lineChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="bar-content" role="tabpanel">
                        <div class="position-relative" style="height: 300px; width: 100%;">
                             <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card shadow border-0 h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-list-check"></i> Chi tiết {{ $reportTitle }}
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3">Danh mục</th>
                                <th class="text-end">Số tiền</th>
                                <th class="text-end pe-3">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categoryData as $name => $amount)
                                @php 
                                    $currentTotal = ($type == 'income') ? $totalIncome : $totalExpense;
                                    $percent = $currentTotal > 0 ? ($amount / $currentTotal) * 100 : 0; 
                                    $textColor = ($type == 'income') ? 'text-success' : 'text-danger';
                                @endphp
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary">{{ $name }}</td>
                                    <td class="text-end fw-bold {{ $textColor }}">{{ number_format($amount) }} đ</td>
                                    <td class="text-end pe-3">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill">
                                            {{ number_format($percent, 1) }}%
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(count($categoryData) == 0)
                        <div class="text-center py-5 text-muted">Chưa có dữ liệu.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @php
            $isIncome = ($type == 'income');
            $lineLabel = $isIncome ? 'Thu nhập theo ngày (VNĐ)' : 'Chi tiêu theo ngày (VNĐ)';
            $lineColor = $isIncome ? '#198754' : '#ed4f7b';
            $lineBg    = $isIncome ? 'rgba(25, 135, 84, 0.1)' : 'rgba(237, 79, 123, 0.1)';
        @endphp

        // Cấu hình chung cho ChartJS responsive
        Chart.defaults.maintainAspectRatio = false;

        const ctxPie = document.getElementById('pieChart');
        if (ctxPie) {
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($chartPieLabels) !!},
                    datasets: [{
                        data: {!! json_encode($chartPieData) !!},
                        backgroundColor: [
                            '#22939bff', '#f48fb1', '#B0E0E6', '#ed4f7b', '#6f42c1', 
                            '#fd7e14', '#20c997', '#e83e8c', '#6610f2'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }

        const ctxLine = document.getElementById('lineChart');
        if (ctxLine) {
            new Chart(ctxLine, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLineLabels) !!}, 
                    datasets: [{
                        label: '{{ $lineLabel }}',
                        data: {!! json_encode($chartLineData) !!},
                        borderColor: '{{ $lineColor }}',
                        backgroundColor: '{{ $lineBg }}',
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const ctxBar = document.getElementById('barChart');
        if (ctxBar) {
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: ['Tổng Thu Nhập', 'Tổng Chi Tiêu'],
                    datasets: [{
                        label: 'Số tiền (VNĐ)',
                        data: [{{ $totalIncome }}, {{ $totalExpense }}],
                        backgroundColor: ['#198754', '#ed4f7b'],
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
    });
</script>
@endsection
