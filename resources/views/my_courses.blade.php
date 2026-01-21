@extends('layout')

@section('content')

<style>
    /* CSS cho trang My Courses */
    .dashboard-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    
    .course-thumb {
        width: 80px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.3s;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .status-success { background-color: #d1e7dd; color: #0f5132; }

    .summary-box {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border-left: 5px solid #0d6efd;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        margin-bottom: 1.5rem;
    }
</style>

<div class="container my-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Khóa học của tôi</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 bg-primary text-white h-100">
                
                <div class="mb-3">
                    <div class="rounded-circle overflow-hidden border border-3 border-white shadow mx-auto d-flex justify-content-center align-items-center bg-white text-primary" 
                         style="width: 100px; height: 100px;">
                        
                        @if(Auth::user()->avatar)
                            <img src="{{ asset(Auth::user()->avatar) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fa fa-user" style="font-size: 3rem;"></i>
                        @endif

                    </div>
                </div>

                <h5 class="fw-bold">{{ Auth::user()->full_name }}</h5>
                <p class="small opacity-75 mb-0">{{ Auth::user()->email }}</p>
                
                <div class="mt-3">
                    <a href="{{ route('student.profile') }}" class="btn btn-outline-light btn-sm w-100 rounded-pill fw-bold">
                        <i class="fa fa-cog me-1"></i> Chỉnh sửa hồ sơ
                    </a>
                </div>

                <hr class="bg-white opacity-50 my-3">
                <div class="text-start px-2">
                    <p class="mb-2"><i class="fa fa-phone me-2"></i> {{ Auth::user()->phone }}</p>
                    <p class="mb-0"><i class="fa fa-map-marker-alt me-2"></i> {{ Auth::user()->student->address ?? 'Chưa cập nhật' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            
            <div class="row mb-2">
                <div class="col-md-12">
                    <div class="summary-box d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-0 text-secondary">Tổng quan học tập</h5>
                            <p class="text-muted mb-0 small">Theo dõi tiến độ đăng ký của bạn</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary fs-6 rounded-pill px-3 py-2">
                                {{ $myRegistrations->total() }} Khóa học đã đăng ký
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card dashboard-card">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fa fa-graduation-cap me-2"></i> Danh sách lớp học</h5>
                </div>
                <div class="card-body p-0">
                    @if($myRegistrations->count() > 0)
                        <div class="table-responsive">
                            
                            <table class="table table-hover align-middle mb-0 text-nowrap">
                                <thead class="bg-light text-secondary small text-uppercase">
                                    <tr>
                                        <th>STT</th>
                                        <th>Khóa học</th>
                                        <th>Thời gian</th>
                                        <th>Học phí</th>
                                        <th>Trạng thái</th>
                                        <th class="text-end pe-4">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myRegistrations as $reg)
                                    <tr>
                                        <td class="text-center fw-bold text-muted">
                                            {{ $myRegistrations->firstItem() + $loop->index }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $reg->course->image ?? 'https://via.placeholder.com/100x60' }}" 
                                                     class="course-thumb me-3" alt="Thumb">
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $reg->course->name }}</div>
                                                    <small class="text-muted">Mã: KH-{{ $reg->course->id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small text-muted"><i class="fa fa-calendar-alt me-1"></i> KG: {{ \Carbon\Carbon::parse($reg->course->start_date)->format('d/m/Y') }}</div>
                                            <div class="small text-muted"><i class="fa fa-clock me-1"></i> ĐK: {{ $reg->created_at->format('H:i d/m/Y') }}</div>
                                        </td>
                                        <td class="fw-bold text-danger">
                                            {{ number_format($reg->course->tuition_fee, 0, ',', '.') }} đ
                                        </td>
                                        
                                        <td>
                                            @if($reg->status == 'approved')
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                                    <i class="fa fa-check-circle me-1"></i> Đã nhập học
                                                </span>
                                            @else
                                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning rounded-pill px-3 py-2">
                                                    <i class="fa fa-clock me-1"></i> Chờ duyệt
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-end pe-4">
                                            @if($reg->status == 'pending')
                                                <form action="{{ route('registration.cancel', $reg->id) }}" method="POST" class="d-inline" 
                                                      onsubmit="confirmAction(event, 'Bạn có chắc chắn muốn hủy đăng ký khóa học này không?');">
                                                    @csrf
                                                    <button class="btn btn-sm btn-outline-danger rounded-pill">
                                                        <i class="fa fa-times"></i> Hủy đăng ký
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-sm btn-light text-muted rounded-pill border" disabled style="cursor: not-allowed; opacity: 0.7;">
                                                    <i class="fa fa-lock me-1"></i> Không thể hủy
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="p-3 d-flex justify-content-center">
                            {{ $myRegistrations->links('pagination::bootstrap-5') }}
                        </div>

                    @else
                        <div class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" alt="Empty" width="120" class="mb-3 opacity-50">
                            <h5 class="text-muted fw-bold">Bạn chưa đăng ký khóa học nào</h5>
                            <p class="text-muted mb-4">Hãy khám phá các khóa học hấp dẫn của chúng tôi ngay hôm nay!</p>
                            <a href="{{ route('page.courses') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold">
                                <i class="fa fa-search me-2"></i> Tìm khóa học ngay
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection