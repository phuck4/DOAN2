@extends('layout')

@section('content')

<style>
    /* 1. CSS cho Banner */
    .hero-wrap {
        position: relative;
        width: 100vw;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
        margin-bottom: 3rem;
        overflow: hidden;
    }

    .carousel-item, 
    .hero-slide {
        height: 400px;
        width: 100%;
        object-fit: cover;
        object-position: center;
        
        border-radius: 0 !important; 
        border: none !important;
    }

    /* Lớp phủ đen mờ */
    .carousel-item::after {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.4); 
        border-radius: 0 !important;
    }

    /* Căn giữa nội dung chữ */
    .carousel-caption {
        top: 50%;
        transform: translateY(-50%);
        bottom: initial;
        padding-bottom: 0;
        z-index: 2;
    }
    
    .text-shadow { text-shadow: 2px 4px 8px rgba(0,0,0,0.8); }

    /* 2. CSS cho Course Card */
    .course-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        background: #fff;
    }

    .course-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .course-img-wrapper {
        position: relative;
        height: 220px;
        overflow: hidden;
    }

    .course-img-wrapper img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform 0.5s ease;
    }

    .course-card:hover .course-img-wrapper img {
        transform: scale(1.1);
    }
    
    /* Nhãn trạng thái */
    .course-badge {
        position: absolute;
        top: 15px; right: 15px;
        background: rgba(255, 255, 255, 0.95);
        color: #333;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        z-index: 1;
    }
    .badge-open { color: #198754; }
    .badge-upcoming { color: #ffc107; }

    .btn-action {
        border-radius: 50px;
        padding: 8px 0;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.85rem;
    }
</style>

<section class="hero-wrap">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="hero-slide d-block w-100" src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?w=1600&q=80" alt="Khóa học">
                <div class="carousel-caption">
                    <h1 class="fw-bold display-4 text-shadow mb-3">Trung tâm Ngoại ngữ Quốc Tế</h1>
                    <p class="lead mb-4 text-shadow fs-4">Học ngoại ngữ – Mở cánh cửa tương lai</p>
                    <a href="{{ route('page.courses') }}" class="btn btn-light text-primary fw-bold px-5 py-3 rounded-pill shadow-lg">
                        <i class="fa fa-book-open me-2"></i> KHÁM PHÁ KHÓA HỌC
                    </a>
                </div>
            </div>

            <div class="carousel-item">
                <img class="hero-slide d-block w-100" src="https://images.unsplash.com/photo-1543269865-cbf427effbad?w=1600&q=80" alt="Lớp học">
                <div class="carousel-caption">
                    <h2 class="fw-bold display-4 text-shadow mb-3">Môi trường học tập chuẩn Quốc tế</h2>
                    <p class="lead mb-4 text-shadow fs-4">Không gian hiện đại, thân thiện và tương tác cao</p>
                    <a href="{{ route('page.schedule') }}" class="btn btn-primary fw-bold px-5 py-3 rounded-pill shadow-lg">
                        <i class="fa fa-calendar-alt me-2"></i> XEM LỊCH HỌC
                    </a>
                </div>
            </div>

            <div class="carousel-item">
                <img class="hero-slide d-block w-100" src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=1600&q=80" alt="Giảng viên">
                <div class="carousel-caption">
                    <h2 class="fw-bold display-4 text-shadow mb-3">Đội ngũ Giảng viên Giàu kinh nghiệm</h2>
                    <p class="lead mb-4 text-shadow fs-4">Tương tác trực tiếp với giáo viên bản ngữ</p>
                    <a href="{{ route('page.intro') }}" class="btn btn-success fw-bold px-5 py-3 rounded-pill shadow-lg">
                        <i class="fa fa-info-circle me-2"></i> VỀ CHÚNG TÔI
                    </a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
    </div>
</section>

<div class="container pb-5">
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-left: 5px solid #0d6efd !important;">
                <div class="card-body p-4">
                    <h4 class="text-primary fw-bold mb-3"><i class="fa fa-bullhorn me-2"></i> Thông báo mới nhất</h4>
                    
                    @forelse($announcements as $tb)
                        <div class="d-flex align-items-start mb-3 border-bottom pb-2">
                            <div class="bg-light text-primary rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                <i class="fa fa-bell"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">{{ $tb->title }}</h6>
                                <p class="text-muted small mb-1">{{ Str::limit($tb->content, 150) }}</p>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">
                                    <i class="fa fa-clock me-1"></i> {{ $tb->created_at->format('d/m/Y') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted fst-italic">Hiện chưa có thông báo nào.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-success border-start border-5 border-success ps-3">
            <i class="fa fa-door-open me-2"></i> Khóa học đang mở
        </h3>
        <a href="{{ route('page.courses') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">Xem tất cả <i class="fa fa-arrow-right"></i></a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        @forelse($openCourses as $kh)
        <div class="col">
            <div class="card h-100 course-card shadow-sm">
            <div class="course-img-wrapper">
                <span class="course-badge badge-open"><i class="fa fa-check-circle me-1"></i> Đang nhận học viên</span>
                <img src="{{ $kh->image ?? 'https://via.placeholder.com/300x200' }}" alt="{{ $kh->name }}">
            </div>
            <div class="card-body d-flex flex-column">
                <h5 class="fw-bold text-dark mb-2">{{ $kh->name }}</h5>
                <p class="small text-muted mb-3"><i class="fa fa-calendar-alt me-1 text-primary"></i> Khai giảng: {{ \Carbon\Carbon::parse($kh->start_date)->format('d/m/Y') }}</p>
                
                <div class="mt-auto">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-success fw-bold fs-5">{{ number_format($kh->tuition_fee, 0, ',', '.') }} đ</span>
                    </div>
                </div>
            </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
            <p class="text-muted">Hiện chưa có khóa học nào đang mở.</p>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-warning text-dark border-start border-5 border-warning ps-3">
            <i class="fa fa-hourglass-half me-2"></i> Sắp khai giảng
        </h3>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse($upcomingCourses as $kh)
        <div class="col">
            <div class="card h-100 course-card shadow-sm">
            <div class="course-img-wrapper">
                <span class="course-badge badge-upcoming"><i class="fa fa-clock me-1"></i> Sắp mở</span>
                <img src="{{ $kh->image ?? 'https://via.placeholder.com/300x200' }}" alt="{{ $kh->name }}">
            </div>
            <div class="card-body">
                <h5 class="fw-bold text-dark mb-2">{{ $kh->name }}</h5>
                <p class="small text-muted mb-3"><i class="fa fa-calendar-alt me-1 text-primary"></i> Dự kiến: {{ \Carbon\Carbon::parse($kh->start_date)->format('d/m/Y') }}</p>
                <hr class="opacity-25 my-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-danger fw-bold">{{ number_format($kh->tuition_fee, 0, ',', '.') }} đ</span>
                </div>
            </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Hiện chưa có khóa học sắp mở.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
