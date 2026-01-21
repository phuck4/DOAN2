@extends('layout')

@section('content')

<style>
    /* Hero Banner đẹp */
    .courses-hero {
        background: url('https://images.unsplash.com/photo-1501504905252-473c47e087f8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover;
        height: 350px;
        position: relative;
        display: flex; align-items: center; justify-content: center;
        color: white; margin-bottom: 3rem;
    }
    .courses-hero::before {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(to bottom, rgba(13, 110, 253, 0.9), rgba(0, 0, 0, 0.5));
    }
    .hero-content { position: relative; z-index: 2; text-align: center; }

    /* Card khóa học */
    .course-card {
        border: none; border-radius: 15px; overflow: hidden;
        transition: all 0.3s; background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .course-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    
    .course-img { height: 220px; width: 100%; object-fit: cover; }
    
    /* Badge trạng thái */
    .status-badge {
        position: absolute; top: 15px; right: 15px;
        background: rgba(255,255,255,0.95); padding: 5px 12px;
        border-radius: 30px; font-size: 0.75rem; font-weight: bold;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .status-open { color: #198754; }
    .status-close { color: #ffc107; }

    .btn-detail {
        background: #f8f9fa; color: #333; border: 1px solid #eee; font-weight: 600;
    }
    .btn-register-link {
        background: linear-gradient(45deg, #0d6efd, #0099ff);
        color: white; font-weight: 700; border: none;
    }
    .btn-register-link:hover { color: white; box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4); }
</style>

<section class="courses-hero">
    <div class="hero-content">
        <h1 class="display-4 fw-bold text-uppercase mb-2">Chương trình đào tạo</h1>
        <p class="lead opacity-75">Lộ trình bài bản - Cam kết đầu ra - Chứng chỉ quốc tế</p>
    </div>
</section>

<div class="container mb-5">
    <div class="row justify-content-end mb-4">
        <div class="col-md-4">
            <form action="{{ route('page.courses') }}" method="GET">
                <div class="input-group shadow-sm rounded-pill overflow-hidden">
                    <input type="text" name="search" class="form-control border-0 ps-4" placeholder="Tìm khóa học..." value="{{ request('search') }}">
                    <button class="btn bg-white text-primary border-0 pe-4"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @foreach($courses as $course)
        <div class="col-md-4">
            <div class="card h-100 course-card">
                <div class="position-relative">
                    <img src="{{ $course->image ?? 'https://via.placeholder.com/300x200' }}" class="course-img" alt="{{ $course->name }}">
                    
                    <span class="status-badge {{ $course->status == 'open' ? 'status-open' : 'status-close' }}">
                        <i class="fa {{ $course->status == 'open' ? 'fa-check-circle' : 'fa-clock' }} me-1"></i>
                        {{ $course->status == 'open' ? 'Đang tuyển sinh' : 'Sắp khai giảng' }}
                    </span>
                </div>

                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title fw-bold mb-2">{{ $course->name }}</h5>
                    <p class="text-muted small flex-grow-1">{{ Str::limit($course->description, 80) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                        <span class="text-danger fw-bold fs-5">{{ number_format($course->tuition_fee, 0, ',', '.') }} đ</span>
                        <small class="text-muted"><i class="fa fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($course->start_date)->format('d/m/Y') }}</small>
                    </div>

                    <div class="d-flex gap-2">
                        @if($course->status == 'open')
                            <a href="{{ route('registration.create', ['course_id' => $course->id]) }}" 
                               class="btn btn-register-link w-100 rounded-pill py-2 shadow-sm">
                               Đăng ký ngay <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        @else
                            <button class="btn btn-light w-100 rounded-pill py-2 text-muted fw-bold" disabled>Chưa mở</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mt-5 d-flex justify-content-center">
        {{ $courses->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection