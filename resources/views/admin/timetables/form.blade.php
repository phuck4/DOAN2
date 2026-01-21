@extends('admin.layout')
@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold text-primary">{{ isset($timetable) ? 'Cập nhật' : 'Thêm mới' }} Lịch học</h5></div>
    <div class="card-body p-4">
        <form action="{{ isset($timetable) ? route('admin.timetables.update', $timetable->id) : route('admin.timetables.store') }}" method="POST">
            @csrf @if(isset($timetable)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Chọn lớp</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">-- Chọn lớp --</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ (old('class_id', $timetable->class_id ?? '') == $cls->id) ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Ngày học</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', $timetable->date ?? '') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Giờ bắt đầu</label>
                    <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $timetable->start_time ?? '') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Giờ kết thúc</label>
                    <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $timetable->end_time ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Nội dung buổi học</label>
                    <input type="text" name="content" class="form-control" value="{{ old('content', $timetable->content ?? '') }}">
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="{{ route('admin.timetables.index') }}" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-success px-4">Lưu lại</button>
            </div>
        </form>
    </div>
</div>
@endsection