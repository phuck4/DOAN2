@extends('layout')

@section('content')

<style>
    /* 1. Hero Banner */
    .schedule-hero {
        position: relative;
        background: url('https://images.unsplash.com/photo-1506784983877-45594efa4cbe?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-bottom: 3rem;
    }
    .schedule-hero::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, rgba(13, 110, 253, 0.85), rgba(0, 0, 0, 0.6));
    }
    .hero-content { position: relative; z-index: 1; text-align: center; }

    /* Breadcrumb trong Banner */
    .breadcrumb-item a { color: rgba(255,255,255,0.8); text-decoration: none; }
    .breadcrumb-item.active { color: #fff; font-weight: bold; }
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.6); }

    /* 2. Custom Tabs */
    .custom-pills .nav-link {
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        color: #555;
        background: #f8f9fa;
        margin: 0 5px;
        border: 1px solid #eee;
        transition: all 0.3s;
    }
    .custom-pills .nav-link.active {
        background-color: #0d6efd;
        color: white;
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        border-color: #0d6efd;
    }

    /* 3. Modern Table Styling */
    .schedule-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .table-header {
        background-color: #343a40;
        color: white;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }
    
    /* Cột Ca học (Cột đầu tiên) */
    .time-col {
        background-color: #f8f9fa;
        font-weight: bold;
        color: #0d6efd;
        vertical-align: middle;
        width: 150px;
    }

    /* Khối Lịch học (Event Block) */
    .event-block {
        border-radius: 8px;
        padding: 10px;
        font-size: 0.9rem;
        margin-bottom: 5px;
        transition: transform 0.2s;
    }
    .event-block:hover { transform: scale(1.02); }
    
    .event-blue { background-color: #e7f1ff; color: #0d6efd; border-left: 4px solid #0d6efd; }
    .event-green { background-color: #d1e7dd; color: #0f5132; border-left: 4px solid #198754; }
    .event-orange { background-color: #fff3cd; color: #856404; border-left: 4px solid #ffc107; }
    .event-red { background-color: #f8d7da; color: #842029; border-left: 4px solid #dc3545; }

    .room-badge {
        display: inline-block;
        font-size: 0.75rem;
        background: rgba(255,255,255,0.6);
        padding: 2px 6px;
        border-radius: 4px;
        margin-top: 4px;
    }
</style>

<section class="schedule-hero">
    <div class="hero-content">
        <h1 class="display-4 fw-bold mb-3 text-uppercase">Lịch học & Lịch thi</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-home"></i> Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tra cứu lịch</li>
            </ol>
        </nav>
    </div>
</section>

<div class="container mb-5">
    
    <ul class="nav nav-pills custom-pills mb-5 justify-content-center" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-schedule-tab" data-bs-toggle="pill" data-bs-target="#pills-schedule" type="button">
                <i class="fa fa-calendar-alt me-2"></i>Thời khóa biểu
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-exam-tab" data-bs-toggle="pill" data-bs-target="#pills-exam" type="button">
                <i class="fa fa-file-signature me-2"></i>Lịch thi
            </button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        
        <div class="tab-pane fade show active" id="pills-schedule">
            <div class="card schedule-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center mb-0 align-middle">
                            <thead class="table-header">
                                <tr>
                                    <th class="py-3">Ca học</th>
                                    <th class="py-3">Thứ 2</th>
                                    <th class="py-3">Thứ 3</th>
                                    <th class="py-3">Thứ 4</th>
                                    <th class="py-3">Thứ 5</th>
                                    <th class="py-3">Thứ 6</th>
                                    <th class="py-3">Thứ 7 - CN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="time-col">
                                        <i class="fa fa-sun fs-4 mb-1"></i><br>
                                        SÁNG<br>
                                        <span class="small fw-normal text-muted">08:00 - 10:00</span>
                                    </td>
                                    <td></td>
                                    <td>
                                        <div class="event-block event-blue shadow-sm">
                                            <div class="fw-bold">Tiếng Hàn SC1</div>
                                            <span class="room-badge"><i class="fa fa-map-marker-alt"></i> P.301</span>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td>
                                        <div class="event-block event-blue shadow-sm">
                                            <div class="fw-bold">Tiếng Hàn SC1</div>
                                            <span class="room-badge"><i class="fa fa-map-marker-alt"></i> P.301</span>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td>
                                        <div class="event-block event-orange shadow-sm">
                                            <div class="fw-bold">Tiếng Nhật N5</div>
                                            <span class="room-badge"><i class="fa fa-map-marker-alt"></i> P.202</span>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="time-col">
                                        <i class="fa fa-cloud-sun fs-4 mb-1"></i><br>
                                        CHIỀU<br>
                                        <span class="small fw-normal text-muted">14:00 - 16:00</span>
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <div class="event-block event-red shadow-sm">
                                            <div class="fw-bold">Luyện IELTS</div>
                                            <span class="room-badge"><i class="fa fa-laptop"></i> P.LAB</span>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="time-col">
                                        <i class="fa fa-moon fs-4 mb-1"></i><br>
                                        TỐI<br>
                                        <span class="small fw-normal text-muted">18:30 - 20:00</span>
                                    </td>
                                    <td>
                                        <div class="event-block event-green shadow-sm">
                                            <div class="fw-bold">Anh Giao Tiếp</div>
                                            <span class="room-badge"><i class="fa fa-map-marker-alt"></i> P.101</span>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td>
                                        <div class="event-block event-green shadow-sm">
                                            <div class="fw-bold">Anh Giao Tiếp</div>
                                            <span class="room-badge"><i class="fa fa-map-marker-alt"></i> P.101</span>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td>
                                        <div class="event-block event-green shadow-sm">
                                            <div class="fw-bold">Anh Giao Tiếp</div>
                                            <span class="room-badge"><i class="fa fa-map-marker-alt"></i> P.101</span>
                                        </div>
                                    </td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pills-exam">
            <div class="card schedule-card border-top border-4 border-danger">
                <div class="card-body">
                    <h4 class="text-danger fw-bold mb-4 border-bottom pb-2"><i class="fa fa-bell me-2"></i>Lịch thi sắp tới</h4>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Kỳ thi</th>
                                    <th>Môn thi</th>
                                    <th>Ngày thi</th>
                                    <th>Giờ thi</th>
                                    <th>Phòng thi</th>
                                    <th>Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge bg-primary">Giữa khóa</span></td>
                                    <td class="fw-bold">Tiếng Anh Giao Tiếp</td>
                                    <td>25/11/2025</td>
                                    <td class="text-danger fw-bold">18:30</td>
                                    <td>P.101</td>
                                    <td><i class="fa fa-id-card me-1 text-muted"></i> Mang thẻ học viên</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-danger">Cuối khóa</span></td>
                                    <td class="fw-bold">Tiếng Nhật N5</td>
                                    <td>30/11/2025</td>
                                    <td class="text-danger fw-bold">08:00</td>
                                    <td>P.202</td>
                                    <td><i class="fa fa-pen me-1 text-muted"></i> Không dùng tài liệu</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="fa fa-exclamation-triangle me-2"></i> Lưu ý: Học viên vui lòng có mặt trước giờ thi 15 phút để làm thủ tục.
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection