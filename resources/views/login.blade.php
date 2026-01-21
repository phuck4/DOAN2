@extends('layout')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4>Đăng nhập hệ thống</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Tên đăng nhập</label>
                        <input type="text" class="form-control" id="username" name="username" required placeholder="Nhập username">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Nhập mật khẩu">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                </form>
                
                <hr>
                <div class="text-center">
                    <a href="#" class="text-decoration-none">Quên mật khẩu?</a> | 
                    <a href="#" class="text-decoration-none">Đăng ký tài khoản mới</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection