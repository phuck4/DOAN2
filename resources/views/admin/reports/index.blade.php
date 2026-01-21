@extends('admin.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-primary text-white p-4 rounded-top-4">
                <h4 class="mb-0 fw-bold">Xuất báo cáo hệ thống</h4>
                <p class="mb-0 opacity-75">Trích xuất dữ liệu, danh sách và báo cáo tài chính</p>
            </div>
            <div class="card-body p-5">
                <form action="{{ route('admin.reports.export') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-uppercase text-secondary small">1. Loại báo cáo</label>
                        <div class="row g-3">
                            <div class="col-md-6 col-lg-3">
                                <label class="card h-100 border-2 cursor-pointer p-3 text-center radio-card">
                                    <input type="radio" name="type" value="registrations" checked class="d-none" onclick="toggleDate(false)">
                                    <div class="icon-box text-primary bg-primary bg-opacity-10 mx-auto mb-2">
                                        <i class="bi bi-file-earmark-text fs-3"></i>
                                    </div>
                                    <span class="fw-bold d-block small">Đơn đăng ký</span>
                                </label>
                            </div>

                            <div class="col-md-6 col-lg-3">
                                <label class="card h-100 border-2 cursor-pointer p-3 text-center radio-card">
                                    <input type="radio" name="type" value="students" class="d-none" onclick="toggleDate(false)">
                                    <div class="icon-box text-success bg-success bg-opacity-10 mx-auto mb-2">
                                        <i class="bi bi-people fs-3"></i>
                                    </div>
                                    <span class="fw-bold d-block small">Danh sách học viên</span>
                                </label>
                            </div>

                            <div class="col-md-6 col-lg-3">
                                <label class="card h-100 border-2 cursor-pointer p-3 text-center radio-card">
                                    <input type="radio" name="type" value="courses" class="d-none" onclick="toggleDate(false)">
                                    <div class="icon-box text-warning bg-warning bg-opacity-10 mx-auto mb-2">
                                        <i class="bi bi-book fs-3"></i>
                                    </div>
                                    <span class="fw-bold d-block small">Danh sách khóa học</span>
                                </label>
                            </div>

                            <div class="col-md-6 col-lg-3">
                                <label class="card h-100 border-2 cursor-pointer p-3 text-center radio-card">
                                    <input type="radio" name="type" value="revenue" class="d-none" onclick="toggleDate(true)">
                                    <div class="icon-box text-danger bg-danger bg-opacity-10 mx-auto mb-2">
                                        <i class="bi bi-currency-dollar fs-3"></i>
                                    </div>
                                    <span class="fw-bold d-block small">Doanh thu</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 d-none p-3 bg-light rounded-3 border" id="date-picker-area">
                        <label class="form-label fw-bold text-uppercase text-secondary small"><i class="bi bi-calendar3 me-1"></i> 2. Khoảng thời gian thống kê</label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" name="from_date" class="form-control" id="fromDate">
                                    <label for="fromDate">Từ ngày</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" name="to_date" class="form-control" id="toDate">
                                    <label for="toDate">Đến ngày</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-text text-muted small mt-2">* Để trống nếu muốn xuất toàn bộ thời gian</div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold text-uppercase text-secondary small">3. Định dạng xuất ra</label>
                        <div class="d-flex gap-4 p-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" id="fmt1" value="pdf" checked>
                                <label class="form-check-label fw-bold" for="fmt1"><i class="bi bi-file-pdf text-danger me-1 fs-5"></i> File PDF (In ấn)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" id="fmt2" value="word">
                                <label class="form-check-label fw-bold" for="fmt2"><i class="bi bi-file-word text-primary me-1 fs-5"></i> File Word</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="format" id="fmt3" value="excel">
                                <label class="form-check-label fw-bold" for="fmt3"><i class="bi bi-file-excel text-success me-1 fs-5"></i> File Excel</label>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow hover-scale">
                            <i class="bi bi-download me-2"></i> Tiến hành xuất file
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleDate(show) {
        const area = document.getElementById('date-picker-area');
        if (show) {
            area.classList.remove('d-none');
            // Tự động focus để người dùng biết cần nhập
            document.getElementById('fromDate').focus();
        } else {
            area.classList.add('d-none');
        }
    }
</script>

<style>
    .icon-box { width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s; }
    .radio-card { transition: all 0.2s; border: 2px solid #e9ecef; }
    .radio-card:hover { transform: translateY(-3px); border-color: #dee2e6; }
    .cursor-pointer { cursor: pointer; }
    
    /* Hiệu ứng khi được chọn */
    .radio-card input:checked ~ .icon-box { background-color: #0d6efd !important; color: white !important; }
    .radio-card:has(input:checked) { border-color: #0d6efd; background-color: #f0f8ff; }
    
    /* Riêng cho từng màu khi checked */
    .radio-card:has(input[value="revenue"]:checked) { border-color: #dc3545; background-color: #fff5f5; }
    .radio-card input[value="revenue"]:checked ~ .icon-box { background-color: #dc3545 !important; }

    .hover-scale:hover { transform: scale(1.02); }
</style>
@endsection