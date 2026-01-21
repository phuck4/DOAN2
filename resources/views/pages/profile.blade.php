@extends('layout')

@section('content')

<style>
    /* 1. PAGE HEADER HIỆN ĐẠI */
    .page-header {
        background: #fff;
        padding: 25px 0;
        border-bottom: 1px solid #eaeaea;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }

    /* 2. CUSTOM BREADCRUMB */
    .custom-breadcrumb {
        background: transparent;
        padding: 0;
        margin-bottom: 5px;
    }
    .custom-breadcrumb .breadcrumb-item {
        font-size: 0.9rem;
        font-weight: 500;
    }
    .custom-breadcrumb .breadcrumb-item a {
        color: #6c757d;
        text-decoration: none;
        transition: color 0.2s;
    }
    .custom-breadcrumb .breadcrumb-item a:hover {
        color: #0d6efd;
    }
    .custom-breadcrumb .breadcrumb-item.active {
        color: #0d6efd;
        font-weight: 600;
    }
    .custom-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        font-size: 1.2rem;
        line-height: 0.8;
        color: #ccc;
        padding: 0 8px;
    }

    /* 3. PROFILE CARD */
    .profile-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .profile-avatar-upload {
        position: relative;
        display: inline-block;
    }
    .avatar-circle {
        width: 100px; height: 100px;
        background: #e3f2fd;
        color: #0d6efd;
        font-size: 2.5rem;
        display: flex; align-items: center; justify-content: center;
        border-radius: 50%;
        margin: 0 auto;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.2);
        overflow: hidden; /* Để ảnh không bị tràn ra ngoài hình tròn */
    }
    .cursor-pointer {
        cursor: pointer;
    }
</style>

<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb custom-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-home me-1"></i> Trang chủ</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('student.myCourses') }}">Học tập</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Hồ sơ cá nhân</li>
                    </ol>
                </nav>
                <h2 class="fw-bold text-dark mb-0">Cài đặt tài khoản</h2>
            </div>
            <a href="{{ route('student.myCourses') }}" class="btn btn-light border shadow-sm rounded-pill px-4 fw-bold">
                <i class="fa fa-arrow-left me-2"></i> Quay lại
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">
    <form action="{{ route('student.updateProfile') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="row justify-content-center">
            
            <div class="col-md-4 mb-4">
                <div class="card profile-card text-center p-4 h-100 bg-white">
                    <div class="profile-avatar-upload mb-3">
                        <div class="avatar-circle">
                            @if($user->avatar)
                                <img src="{{ asset($user->avatar) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="fa fa-user"></i>
                            @endif
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->full_name }}</h5>
                    <p class="text-muted small mb-3">Tên đăng nhập: {{ $user->username }}</p>
                    
                    <div class="d-grid gap-2">
                        <label for="avatarInput" class="btn btn-outline-primary rounded-pill btn-sm cursor-pointer">
                            <i class="fa fa-camera me-1"></i> Thay đổi ảnh đại diện
                        </label>
                        <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/*" onchange="previewAvatar(this)">
                    </div>

                    <hr class="my-4 opacity-10">
                    
                    <div class="text-start">
                        <small class="text-uppercase text-muted fw-bold" style="font-size: 0.75rem;">Thông tin liên hệ</small>
                        <div class="mt-3 d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-3"><i class="fa fa-envelope text-primary"></i></div>
                            <div class="text-truncate">{{ $user->email }}</div>
                        </div>
                        <div class="mt-3 d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-3"><i class="fa fa-phone text-success"></i></div>
                            <div>{{ $user->phone }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card profile-card">
                    <div class="card-body p-4 p-md-5">
                        <h5 class="fw-bold text-primary mb-4"><i class="fa fa-pen-to-square me-2"></i> Chỉnh sửa thông tin</h5>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Họ và tên</label>
                                <input type="text" name="full_name" class="form-control bg-light border-0 py-2" value="{{ old('full_name', $user->full_name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control bg-light border-0 py-2" value="{{ old('phone', $user->phone) }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Địa chỉ liên hệ</label>
                                <input type="text" name="address" class="form-control bg-light border-0 py-2" value="{{ old('address', $student->address ?? '') }}" placeholder="Nhập địa chỉ cụ thể...">
                            </div>

                            <div class="col-12">
                                <hr class="my-2 opacity-10">
                            </div>

                            <div class="col-12">
                                <h6 class="fw-bold text-danger mb-3"><i class="fa fa-shield-alt me-2"></i> Bảo mật (Đổi mật khẩu)</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Mật khẩu mới</label>
                                <input type="password" name="password" class="form-control bg-light border-0 py-2" placeholder="Bỏ trống nếu không đổi">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Nhập lại mật khẩu</label>
                                <input type="password" name="password_confirmation" class="form-control bg-light border-0 py-2" placeholder="Xác nhận mật khẩu mới">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-5">
                            <a href="{{ route('student.myCourses') }}" class="btn btn-light rounded-pill px-4 me-2 fw-bold text-muted">Hủy bỏ</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                <i class="fa fa-save me-2"></i> Lưu thay đổi
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.querySelector('.avatar-circle').innerHTML = 
                    '<img src="'+e.target.result+'" style="width: 100%; height: 100%; object-fit: cover;">';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection