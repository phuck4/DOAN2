@extends('admin.layout')
@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold text-primary">{{ isset($class) ? 'Cập nhật' : 'Thêm mới' }} Lớp học</h5></div>
    <div class="card-body p-4">
        <form action="{{ isset($class) ? route('admin.classes.update', $class->id) : route('admin.classes.store') }}" method="POST">
            @csrf @if(isset($class)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tên lớp</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $class->name ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Khóa học</label>
                    <select name="course_id" class="form-select">
                        <option value="">-- Chọn khóa --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ (old('course_id', $class->course_id ?? '') == $c->id) ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Lịch học</label>
                    <input type="text" name="schedule" class="form-control" placeholder="VD: T2-T4-T6 (18h-20h)" value="{{ old('schedule', $class->schedule ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Giáo viên</label>
                    <input type="text" name="teacher" class="form-control" value="{{ old('teacher', $class->teacher ?? '') }}" required>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-success px-4">Lưu lại</button>
            </div>
        </form>
    </div>
</div>
@endsection