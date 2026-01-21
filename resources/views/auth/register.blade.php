@extends('layout')

@section('content')

<style>
    /* 1. Khung bao ngoài */
    .auth-container {
        min-height: 90vh;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 40px 0;
    }

    /* 2. Hộp chứa chính (Flexbox 2 cột) */
    .auth-box {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        overflow: hidden;
        max-width: 1100px; /* Rộng hơn trang login chút vì form dài */
        width: 95%;
        display: flex;
        min-height: 600px;
    }

    /* 3. Cột trái: Hình ảnh (Giống trang Login) */
    .auth-left {
        flex: 1; /* Chiếm 1 phần */
        background: url('https://images.unsplash.com/photo-1434030216411-0b793f4b4173?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80') center/cover no-repeat;
        position: relative;
        display: none; /* Mặc định ẩn trên mobile */
    }
    
    /* Lớp phủ màu trên ảnh */
    .auth-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to bottom, rgba(13, 110, 253, 0.85), rgba(13, 110, 253, 0.5));
        display: flex; flex-direction: column; justify-content: center; align-items: center;
        color: white; text-align: center; padding: 40px;
    }

    /* 4. Cột phải: Form */
    .auth-right {
        flex: 1.3; /* Chiếm 1.3 phần (rộng hơn ảnh) */
        padding: 50px 40px;
        background: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* Chỉ hiện ảnh trên màn hình lớn (PC/Tablet) */
    @media (min-width: 992px) { 
        .auth-left { display: block; } 
    }

    /* Floating Label đẹp */
    .form-floating > .form-control {
        border-radius: 10px;
        border: 1px solid #eee;
        background: #f8f9fa;
    }
    .form-floating > .form-control:focus {
        border-color: #0d6efd;
        box-shadow: none;
        background: #fff;
    }
    .form-floating > label { padding-left: 15px; color: #6c757d; }

    /* Nút Đăng ký */
    .btn-register {
        background: #0d6efd;
        color: white;
        padding: 14px;
        border-radius: 10px;
        font-weight: 700;
        width: 100%;
        border: none;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
        margin-top: 10px;
    }
    .btn-register:hover {
        background: #0b5ed7;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    }

    /* Icon mắt */
    .password-toggle {
        position: absolute; top: 50%; right: 15px;
        transform: translateY(-50%); cursor: pointer; color: #6c757d; z-index: 5;
    }
</style>

<div class="auth-container">
    <div class="auth-box">
        
        <div class="auth-left">
            <div class="auth-overlay">
                <h2 class="fw-bold mb-3 display-6">Bắt đầu hành trình!</h2>
                <p class="fs-5 opacity-75 mb-4">Gia nhập cộng đồng hơn 5000+ học viên thành đạt.</p>
                <div class="border-top border-light w-50 my-3 opacity-50"></div>
                <p class="small fst-italic">"Học ngoại ngữ hôm nay, làm chủ tương lai ngày mai."</p>
            </div>
        </div>

        <div class="auth-right">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary text-uppercase mb-1">Đăng ký tài khoản</h3>
                <p class="text-muted small">Điền thông tin để trở thành học viên chính thức</p>
            </div>

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                
                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="form-floating">
                            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" id="username" placeholder="Username" value="{{ old('username') }}" required>
                            <label for="username">Tên đăng nhập</label>
                        </div>
                        @error('username') <small class="text-danger ms-1">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-12">
                        <div class="form-floating">
                            <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" id="full_name" placeholder="Họ tên" value="{{ old('full_name') }}" required>
                            <label for="full_name">Họ và tên đầy đủ</label>
                        </div>
                        @error('full_name') <small class="text-danger ms-1">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Email" value="{{ old('email') }}" required>
                            <label for="email">Email</label>
                        </div>
                        @error('email') <small class="text-danger ms-1">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" id="phone" placeholder="SĐT" value="{{ old('phone') }}" required maxlength="10">
                            <label for="phone">Số điện thoại</label>
                        </div>
                        @error('phone') <small class="text-danger ms-1">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating position-relative">
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Mật khẩu" required>
                            <label for="password">Mật khẩu</label>
                            <span class="password-toggle" onclick="togglePass('password')"><i class="fa fa-eye-slash"></i></span>
                        </div>
                        @error('password') <small class="text-danger ms-1">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating position-relative">
                            <input type="password" name="password_confirmation" class="form-control" id="re_password" placeholder="Nhập lại" required>
                            <label for="re_password">Nhập lại mật khẩu</label>
                            <span class="password-toggle" onclick="togglePass('re_password')"><i class="fa fa-eye-slash"></i></span>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn-register">HOÀN TẤT ĐĂNG KÝ</button>
                </div>

                <div class="text-center mt-4 small">
                    Bạn đã có tài khoản? 
                    <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none ms-1">Đăng nhập ngay</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePass(id) {
        let input = document.getElementById(id);
        let icon = input.parentElement.querySelector('i');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        } else {
            input.type = "password";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        }
    }
</script>

@endsection