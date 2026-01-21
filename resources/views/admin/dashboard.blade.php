@extends('admin.layout')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark mb-0">Tổng quan hệ thống</h3>
            <p class="text-muted mb-0">Cập nhật lúc: {{ now()->format('H:i d/m/Y') }}</p>
        </div>
        <a href="" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-arrow-clockwise me-2"></i> Làm mới</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card h-100 p-3 text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 text-uppercase fw-bold mb-2 small">Doanh thu tạm tính</h6>
                    <h3 class="fw-bold mb-0">{{ number_format($revenue ?? 0, 0, ',', '.') }} đ</h3>
                </div>
                <div class="rounded-circle bg-white bg-opacity-25 d-flex justify-content-center align-items-center shadow-sm" style="width: 50px; height: 50px;">
                    <i class="bi bi-currency-dollar fs-3 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-3 border-0 shadow-sm border-start border-5 border-success bg-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase fw-bold mb-2 small">Đơn đăng ký</h6>
                    <h3 class="fw-bold text-dark mb-0">{{ $stats['registrations'] ?? 0 }}</h3>
                </div>
                <div class="rounded-circle bg-success bg-opacity-10 d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-file-earmark-text fs-3 text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-3 border-0 shadow-sm border-start border-5 border-primary bg-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase fw-bold mb-2 small">Tổng Học viên</h6>
                    <h3 class="fw-bold text-dark mb-0">{{ $stats['students'] ?? 0 }}</h3>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-people fs-3 text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-3 border-0 shadow-sm border-start border-5 border-warning bg-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase fw-bold mb-2 small">Khóa học đang mở</h6>
                    <h3 class="fw-bold text-dark mb-0">{{ $stats['courses'] ?? 0 }}</h3>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-10 d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-book fs-3 text-warning"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card stat-card h-100 p-3 border-0 shadow-sm bg-white">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 50px; height: 50px;">
                    <i class="bi bi-easel fs-3 text-info"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-0">{{ $stats['classes'] ?? 0 }}</h3>
                    <h6 class="text-muted text-uppercase fw-bold mb-0 small">Lớp học</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-3 border-0 shadow-sm bg-white">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-danger bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 50px; height: 50px;">
                    <i class="bi bi-clock-history fs-3 text-danger"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-0">{{ $stats['exams'] ?? 0 }}</h3>
                    <h6 class="text-muted text-uppercase fw-bold mb-0 small">Kỳ thi sắp tới</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-3 border-0 shadow-sm bg-white">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-secondary bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 50px; height: 50px;">
                    <i class="bi bi-megaphone fs-3 text-secondary"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-0">{{ $stats['announcements'] ?? 0 }}</h3>
                    <h6 class="text-muted text-uppercase fw-bold mb-0 small">Thông báo</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card h-100 p-3 border-0 shadow-sm bg-white">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-dark bg-opacity-10 d-flex justify-content-center align-items-center me-3" style="width: 50px; height: 50px;">
                    <i class="bi bi-person-gear fs-3 text-dark"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-0">{{ $stats['users'] ?? 0 }}</h3>
                    <h6 class="text-muted text-uppercase fw-bold mb-0 small">Tài khoản hệ thống</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Thống kê đăng ký (7 ngày qua)</h5>
                <span class="badge bg-primary bg-opacity-10 text-primary">Realtime</span>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="height: 350px;">
                    <canvas id="registrationChart" 
                            data-labels="{{ json_encode($chartLabels ?? []) }}"
                            data-values="{{ json_encode($chartData ?? []) }}">
                    </canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Đăng ký mới nhất</h5>
                <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-light text-primary fw-bold">Xem tất cả</a>
            </div>
            <div class="card-body p-0 mt-2">
                <div class="list-group list-group-flush">
                    @foreach($latestRegistrations as $reg)
                    <div class="list-group-item border-0 d-flex align-items-center px-4 py-3 hover-bg-light">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-flex justify-content-center align-items-center me-3 flex-shrink-0" style="width: 45px; height: 45px;">
                            <i class="bi bi-person-fill text-primary fs-5"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="mb-1 fw-bold text-dark text-truncate">{{ $reg->student->full_name ?? 'N/A' }}</h6>
                            <p class="mb-0 small text-muted text-truncate">{{ $reg->course->name ?? '...' }}</p>
                        </div>
                        <div class="text-end ms-2">
                            <span class="d-block small fw-bold text-secondary">{{ $reg->created_at->format('H:i') }}</span>
                            <span class="d-block small text-muted" style="font-size: 10px;">{{ $reg->created_at->format('d/m') }}</span>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($latestRegistrations->isEmpty())
                        <div class="text-center py-5 text-muted">Chưa có dữ liệu</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="pb-5"></div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('registrationChart');
        if (!canvas) return;

        const labels = JSON.parse(canvas.getAttribute('data-labels'));
        const dataValues = JSON.parse(canvas.getAttribute('data-values'));
        
        const ctx = canvas.getContext('2d');

        // Tạo Gradient cho biểu đồ đẹp hơn
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(13, 110, 253, 0.2)');
        gradient.addColorStop(1, 'rgba(13, 110, 253, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Số lượng đăng ký',
                    data: dataValues,
                    borderColor: '#0d6efd',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.4, 
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#0d6efd',
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        ticks: { stepSize: 1 },
                        grid: { borderDash: [5, 5], color: '#f0f0f0' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection