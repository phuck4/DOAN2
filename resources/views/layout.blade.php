<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trung tâm ngoại ngữ Bạc Liêu</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        /* 1. CẤU TRÚC CHUNG */
        body { display: flex; flex-direction: column; min-height: 100vh; background-color: #f9fbfd; font-family: 'Segoe UI', sans-serif; }
        main { flex: 1; }

        /* 3. NAVBAR (MENU CHÍNH) - NỀN TRẮNG HIỆN ĐẠI */
        .navbar-custom { 
            background-color: #ffffff !important;
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        
        /* Logo Text */
        .navbar-brand { 
            font-weight: 800; 
            text-transform: uppercase; 
            color: #0d6efd !important;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        /* GIAO DIỆN PC (> 992px) */
        @media (min-width: 992px) {
            /* Link Menu */
            .navbar-nav .nav-link {
                color: #444 !important;
                font-weight: 600;
                padding: 10px 18px;
                border-radius: 50px;
                transition: all 0.3s;
                font-size: 0.95rem;
            }
            
            /* Hiệu ứng Hover */
            .navbar-nav .nav-link:hover, 
            .navbar-nav .nav-link.active {
                background-color: #eff6ff;
                color: #0d6efd !important;
                transform: translateY(-2px);
            }

            /* Reset Offcanvas trên PC */
            .offcanvas {
                background: transparent !important; width: auto !important; height: auto !important;
                position: static !important; visibility: visible !important; transform: none !important;
                border: none !important; flex-grow: 1; display: flex; align-items: center; transition: none !important;
            }
            .offcanvas-header { display: none; }
            .offcanvas-body { display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 0; overflow: visible !important; }
            
            /* Dropdown PC */
            .dropdown-menu {
                border: none; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); margin-top: 15px; padding: 10px;
            }
            .dropdown-item { padding: 8px 20px; border-radius: 8px; font-weight: 500; color: #555; }
            .dropdown-item:hover { background-color: #eff6ff; color: #0d6efd; }
        }

        /* GIAO DIỆN MOBILE (< 992px) */
        @media (max-width: 991.98px) {
            .navbar-toggler { border: none; color: #333; }
            
            .offcanvas { width: 300px !important; background-color: #fff !important; }
            .offcanvas-header { background-color: #0d6efd; color: white; }
            .btn-close { filter: invert(1); }

            .navbar-nav .nav-link {
                color: #333 !important; padding: 15px 20px; border-bottom: 1px solid #f0f0f0; font-weight: 600;
            }
            .navbar-nav .nav-link:hover { background-color: #f0f8ff; color: #0d6efd !important; padding-left: 25px; }
            .dropdown-menu { border: none; background: #f8f9fa; margin: 0 10px; }
            
            /* Nút đăng ký nổi bật mobile */
            .btn-register-mobile { background-color: #ffc107; color: #fff !important; text-align: center; margin-top: 10px; border-radius: 8px; }
        }

        /* Footer */
        .ttnn-footer { background-color: #f8f9fa; border-top: 1px solid #dee2e6; padding-top: 30px; margin-top: auto; }
    </style>
</head>
<body>

<header>
    @php
        $marqueeContent = \App\Models\Setting::where('key', 'marquee_text')->value('value');
    @endphp

    @if($marqueeContent)
        <div class="bg-primary text-white py-1">
            <div class="container">
                <div class="d-flex align-items-center">
                    <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();">
                        {{ $marqueeContent }}
                    </marquee>
                </div>
            </div>
        </div>
    @endif

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fa fa-graduation-cap me-2"></i>Trung tâm ngoại ngữ
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
                <i class="fa fa-bars fs-2"></i>
            </button>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title fw-bold">DANH MỤC</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>

                <div class="offcanvas-body">
                    <ul class="navbar-nav flex-grow-1 pe-3 ms-lg-4 me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('page.intro') ? 'active' : '' }}" href="{{ route('page.intro') }}">Giới thiệu</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('page.documents') ? 'active' : '' }}" href="{{ route('page.documents') }}">Tài liệu</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('page.courses') ? 'active' : '' }}" href="{{ route('page.courses') }}">Khóa học</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                Lớp & Lịch học
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('student.myCourses') }}"><i class="fa fa-user-check me-2"></i> Lớp học của tôi</a></li>
                                <li><a class="dropdown-item" href="{{ route('page.schedule') }}"><i class="fa fa-calendar-days me-2"></i> Thời khóa biểu & Lịch thi</a></li>
                            </ul>
                        </li>
                        
                        @if(!Auth::check() || Auth::user()->role === 'user')
                            <li class="nav-item">
                                <a class="nav-link fw-bold" href="{{ route('registration.create') }}">Đăng ký học</a>
                            </li>
                        @endif
                    </ul>

                    <ul class="navbar-nav justify-content-end">
                        @if(!Auth::check())
                            <li class="nav-item d-flex align-items-center">
                                <a class="nav-link me-2" href="{{ route('login') }}">Đăng nhập</a>
                                <a class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" href="{{ route('register') }}">Đăng ký</a>
                            </li>
                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle fw-bold text-primary d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    
                                    <div class="rounded-circle d-flex justify-content-center align-items-center overflow-hidden border border-2 border-primary shadow-sm" 
                                        style="width: 35px; height: 35px; background-color: #e3f2fd; flex-shrink: 0;">
                                        
                                        @if(Auth::check() && Auth::user()->avatar)
                                            <img src="{{ asset(Auth::user()->avatar) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <i class="fa fa-user text-primary" style="font-size: 14px;"></i>
                                        @endif

                                    </div>

                                    <span style="line-height: 1;">{{ Auth::user()->full_name ?? Auth::user()->username }}</span>
                                    
                                    </a>

                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                    @if(Auth::user()->role === 'admin')
                                        <li><a class="dropdown-item text-danger fw-bold" href="{{ route('admin.dashboard') }}"><i class="fa fa-gauge me-2"></i> Trang quản trị</a></li>
                                    @endif
                                    <li><a class="dropdown-item" href="{{ route('student.profile') }}"><i class="fa fa-user-gear me-2"></i> Hồ sơ cá nhân</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="fa fa-sign-out-alt me-2"></i> Đăng xuất</a></li>
                                </ul>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer class="bg-primary text-white mt-auto shadow-lg">
    <div class="container py-4 text-center">
        <h5 class="text-uppercase fw-bold mb-3" style="letter-spacing: 1px;">Trung tâm Ngoại ngữ</h5>
        <p class="mb-2 fs-6"><i class="fa fa-map-marker-alt me-2"></i>Số 123 đường Võ Thị Sáu, Phường Bạc Liêu, Tỉnh Cà Mau</p>
        <p class="mb-3 fs-6">
            <i class="fa fa-phone me-2"></i>(02981) 888.888 
                <span class="mx-2">|</span> 
            <i class="fa fa-fax me-2"></i>02981.234.567 
                <span class="mx-2">|</span> 
            <i class="fa fa-envelope me-2"></i>trungtamngoaingublu@gmail.com
        </p>
        <hr class="border-light opacity-50 mx-auto" style="width: 80%;">
        <div class="mt-3 small opacity-75">Bản quyền của © TRUNG TÂM NGOẠI NGỮ BẠC LIÊU 2025</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        // 1. Lấy thông báo từ PHP ra biến JS
        var successMsg = @json(session('success'));
        var errorMsg = @json(session('error'));

        // 2. Kiểm tra và hiển thị
        if (successMsg) {
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: successMsg,
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Tuyệt vời',
                timer: 3000,
                timerProgressBar: true
            });
        }

        if (errorMsg) {
            Swal.fire({
                icon: 'error',
                title: 'Có lỗi xảy ra',
                text: errorMsg,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Thử lại'
            });
        }
    });
</script>
</body>
</html>
