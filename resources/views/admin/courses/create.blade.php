@extends('admin.layout')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Thêm khóa học mới</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tên khóa học <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Ví dụ: Tiếng Anh Giao Tiếp">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Học phí (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="tuition_fee" class="form-control" required min="0" value="0">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Ngày khai giảng <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="upcoming">Sắp mở</option>
                        <option value="open">Đang mở (Cho phép đăng ký)</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Hình ảnh minh họa</label>
                <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả chi tiết</label>
                <textarea name="description" class="form-control" rows="5" placeholder="Nhập mô tả nội dung khóa học..."></textarea>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary">Lưu khóa học</button>
            </div>
        </form>
    </div>
</div>
@endsection