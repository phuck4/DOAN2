@extends('admin.layout')
@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold text-primary">{{ isset($user) ? 'Cập nhật' : 'Thêm mới' }} Tài khoản</h5></div>
    <div class="card-body p-4">
        <form action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
            @csrf @if(isset($user)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" value="{{ old('username', $user->username ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Mật khẩu {{ isset($user) ? '(Để trống nếu không đổi)' : '' }}</label>
                    <input type="password" name="password" class="form-control" {{ isset($user) ? '' : 'required' }}>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Họ tên</label>
                    <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $user->full_name ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Phân quyền</label>
                    <select name="role" class="form-select">
                        <option value="user" {{ (old('role', $user->role ?? '') == 'user') ? 'selected' : '' }}>Học viên</option>
                        <option value="admin" {{ (old('role', $user->role ?? '') == 'admin') ? 'selected' : '' }}>Quản trị viên</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-success px-4">Lưu lại</button>
            </div>
        </form>
    </div>
</div>
@endsection