@extends('layout')

@section('content')

<style>
    /* 1. Modern Hero Section */
    .intro-hero {
        position: relative; /* Để đặt lớp phủ */
        background: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        height: 450px; /* Tăng chiều cao chút để chứa thêm breadcrumb */
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-bottom: 3rem;
        z-index: 1;
    }

    /* Lớp phủ màu xanh để chữ dễ đọc hơn */
    .intro-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, rgba(13, 110, 253, 0.85), rgba(0, 0, 0, 0.5));
        z-index: -1;
    }

    /* Style cho Breadcrumb bên trong Banner */
    .hero-breadcrumb .breadcrumb-item {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
    }
    .hero-breadcrumb .breadcrumb-item.active {
        color: #fff;
        font-weight: bold;
    }
    .hero-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.6);
    }
    .hero-breadcrumb a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: color 0.3s;
    }
    .hero-breadcrumb a:hover {
        color: #ffc107; /* Màu vàng khi hover */
    }

    /* 2. Feature Cards */
    .feature-card {
        transition: all 0.3s ease;
        border: 1px solid #eee;
        border-radius: 15px;
        background: #fff;
        height: 100%;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        border-color: #0d6efd;
    }
    .icon-box {
        width: 80px; height: 80px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px; transition: all 0.3s;
    }
    .feature-card:hover .icon-box { background: #0d6efd; color: white !important; }

    /* 3. Facility Images */
    .facility-img { border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .facility-img img { transition: transform 0.5s ease; width: 100%; height: 250px; object-fit: cover; }
    .facility-img:hover img { transform: scale(1.1); }
</style>

<section class="intro-hero">
    <div class="text-center px-3">
        <h1 class="display-4 fw-bold text-uppercase mb-2" style="letter-spacing: 2px;">Về trung tâm ngoại ngữ</h1>
        
        <p class="lead mb-4 bg-white bg-opacity-10 d-inline-block px-4 py-1 rounded-pill border border-light border-opacity-25">
            Nâng tầm ngôn ngữ – Mở rộng tương lai
        </p>

        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
            <ol class="breadcrumb hero-breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-home me-1"></i>Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page">Giới thiệu</li>
            </ol>
        </nav>
    </div>
</section>

<div class="container mb-5">
    
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="position-relative ps-4 border-start border-5 border-primary">
                <h6 class="text-primary fw-bold text-uppercase ls-1">Câu chuyện của chúng tôi</h6>
                <h2 class="fw-bold mb-4 display-6">Đơn vị đào tạo ngoại ngữ uy tín hàng đầu</h2>
                <p class="text-muted lead">
                    Tự hào là nơi khởi nguồn cho hành trình chinh phục ngôn ngữ của hàng ngàn học viên tại Bạc Liêu và các tỉnh lân cận.
                </p>
                <p>
                    Với phương châm <strong>“Học thật – Dùng được”</strong>, chúng tôi xây dựng môi trường học tập năng động, hiện đại. Đội ngũ giảng viên là sự kết hợp hoàn hảo giữa <strong>giáo viên bản ngữ</strong> và giáo viên Việt Nam giàu kinh nghiệm.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <div class="text-center">
                        <h3 class="fw-bold text-primary mb-0">10+</h3>
                        <small class="text-muted">Năm kinh nghiệm</small>
                    </div>
                    <div class="vr"></div>
                    <div class="text-center">
                        <h3 class="fw-bold text-primary mb-0">5000+</h3>
                        <small class="text-muted">Học viên</small>
                    </div>
                    <div class="vr"></div>
                    <div class="text-center">
                        <h3 class="fw-bold text-primary mb-0">100%</h3>
                        <small class="text-muted">Cam kết đầu ra</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="facility-img">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Team work">
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="feature-card p-4 text-center">
                <div class="icon-box text-primary"><i class="fa fa-bullseye fa-2x"></i></div>
                <h4 class="fw-bold mb-3">Sứ mệnh</h4>
                <p class="text-muted">Mang ngôn ngữ thế giới đến gần hơn với người Việt. Giúp học viên tự tin hội nhập quốc tế.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card p-4 text-center">
                <div class="icon-box text-success"><i class="fa fa-eye fa-2x"></i></div>
                <h4 class="fw-bold mb-3">Tầm nhìn</h4>
                <p class="text-muted">Tiên phong ứng dụng công nghệ vào giảng dạy (EdTech) và mở rộng hợp tác toàn cầu.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card p-4 text-center">
                <div class="icon-box text-warning"><i class="fa fa-handshake fa-2x"></i></div>
                <h4 class="fw-bold mb-3">Giá trị cốt lõi</h4>
                <ul class="list-unstyled text-start d-inline-block text-muted">
                    <li><i class="fa fa-check-circle text-success me-2"></i> Tận tâm & Trách nhiệm</li>
                    <li><i class="fa fa-check-circle text-success me-2"></i> Đổi mới & Sáng tạo</li>
                    <li><i class="fa fa-check-circle text-success me-2"></i> Hợp tác bền vững</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-light p-5 rounded-3 mb-5">
        <div class="text-center mb-4">
            <h6 class="text-primary fw-bold text-uppercase">Không gian học tập</h6>
            <h2 class="fw-bold">Cơ sở vật chất hiện đại</h2>
            <p class="text-muted w-75 mx-auto">Phòng học chuẩn quốc tế, trang bị đầy đủ máy lạnh, máy chiếu và hệ thống âm thanh cao cấp.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4"><div class="facility-img"><img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEi0BfKD5-A-2XHUiSUDusGutjx8dbIkBgqSUJjZ6RmUnOmllke-Ln9pwNMLCl1y0cyoxS7K11mqqd1_jmUoXvBfSClQdChsoy1LLQsxHkoYnTpT7Qmce9EIn7uARd-lOQFTNvDbUhzT4CLD/w640-h480/z2072382179614_4050285f4cbaef4ffbdc2bf84ab7d905.jpg" alt="Lớp học"></div></div>
            <div class="col-md-4"><div class="facility-img"><img src="https://ngoainguanhviet.edu.vn/wp-content/uploads/2023/07/IMG_8616-1024x683.jpg" alt="Giáo viên"></div></div>
            <div class="col-md-4"><div class="facility-img"><img src="https://tienghangiaotiep.edu.vn/images/2017/01/20/dia-chi-hoc-tieng-trung-ly-tuong-sofl.jpg" alt="Môi trường"></div></div>
        </div>
    </div>

    <div class="card border-0 bg-primary text-white shadow text-center p-5 rounded-3">
        <div class="card-body">
            <i class="fa fa-quote-left fa-3x opacity-50 mb-3"></i>
            <h3 class="fst-italic fw-light mb-3">"Học ngoại ngữ hôm nay – Làm chủ tương lai ngày mai."</h3>
            <p class="mb-0 fw-bold">— BAN GIÁM ĐỐC TRUNG TÂM —</p>
        </div>
    </div>
</div>

@endsection