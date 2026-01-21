@extends('admin.layout')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Chỉnh sửa khóa học: {{ $course->name }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') 
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tên khóa học <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ $course->name }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Học phí (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="tuition_fee" class="form-control" required min="0" value="{{ $course->tuition_fee }}">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Ngày khai giảng <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" required value="{{ $course->start_date }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="upcoming" {{ $course->status == 'upcoming' ? 'selected' : '' }}>Sắp mở</option>
                        <option value="open" {{ $course->status == 'open' ? 'selected' : '' }}>Đang mở</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Hình ảnh hiện tại</label><br>
                @if($course->image)
                    <img src="{{ $course->image }}" width="150" class="img-thumbnail mb-2">
                @endif
                <input type="file" name="image_file" class="form-control" accept="image/*">
                <small class="text-muted">Chỉ chọn nếu bạn muốn thay đổi ảnh mới.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả chi tiết</label>
                <textarea name="description" class="form-control" rows="5">{{ $course->description }}</textarea>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection