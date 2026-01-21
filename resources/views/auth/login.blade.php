@extends('layout')

@section('content')

<style>
    .auth-container {
        min-height: 80vh;
        display: flex;
        align-items: center; 
        justify-content: center;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 40px 0;
    }

    .auth-box {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        overflow: hidden;
        max-width: 900px; 
        width: 100%;
        display: flex;
    }

    /* Cột trái: Hình ảnh */
    .auth-left {
        flex: 1;
        background: url('https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80') center/cover no-repeat;
        position: relative;
        display: none; /* Ẩn trên mobile */
    }
    .auth-overlay {
        position: absolute; 
        top: 0; 
        left: 0; 
        width: 100%; 
        height: 100%;
        background: linear-gradient(to bottom, rgba(13,110,253,0.8), rgba(13,110,253,0.4));
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        align-items: center;
        color: white; 
        text-align: center; 
        padding: 30px;
    }

    /* Cột phải: Form */
    .auth-right {
        flex: 1; 
        padding: 50px 40px;
    }

    @media (min-width: 768px) { 
        .auth-left { 
            display: block; 
        } 
    }

    /* Floating Label Input */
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
    
    .btn-login {
        background: #0d6efd; 
        color: white; 
        padding: 12px; 
        border-radius: 10px; 
        font-weight: 600; 
        width: 100%; 
        border: none;
        transition: all 0.3s;
    }

    .btn-login:hover { 
        background: #0b5ed7; 
        transform: translateY(-2px); 
        box-shadow: 0 5px 15px rgba(13,110,253,0.3); 
    }

</style>

<div class="auth-container">
    <div class="container">
        <div class="auth-box mx-auto">
            <div class="auth-left">
                <div class="auth-overlay">
                    <h2 class="fw-bold mb-3">Chào mừng trở lại!</h2>
                    <p class="opacity-75">Tiếp tục hành trình chinh phục ngôn ngữ cùng chúng tôi.</p>
                </div>
            </div>

            <div class="auth-right">
                <h3 class="fw-bold text-primary mb-4 text-center text-uppercase">Đăng nhập</h3>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    
                    <div class="form-floating mb-3">
                        <input type="text" name="login_id" class="form-control" id="loginId" placeholder="Username/Email" value="{{ old('login_id') }}" required>
                        <label for="loginId">Tên đăng nhập hoặc Email</label>
                    </div>

                    <div class="form-floating mb-3 position-relative">
                        <input type="password" name="password" class="form-control" id="password" placeholder="Mật khẩu" required>
                        <label for="password">Mật khẩu</label>
                        <span class="position-absolute top-50 end-0 translate-middle-y me-3 cursor-pointer" onclick="togglePass('password')">
                            <i class="fa fa-eye-slash text-muted"></i>
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Ghi nhớ tôi</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="small text-decoration-none fw-bold">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" class="btn-login">ĐĂNG NHẬP NGAY</button>

                    <div class="text-center mt-4 small">
                        Chưa có tài khoản? <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">Đăng ký tài khoản</a>
                    </div>
                </form>
            </div>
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