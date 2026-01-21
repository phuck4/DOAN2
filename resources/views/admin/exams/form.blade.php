@extends('admin.layout')
@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold text-primary">{{ isset($exam) ? 'Cập nhật' : 'Thêm mới' }} Kỳ thi</h5></div>
    <div class="card-body p-4">
        <form action="{{ isset($exam) ? route('admin.exams.update', $exam->id) : route('admin.exams.store') }}" method="POST">
            @csrf @if(isset($exam)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tên kỳ thi</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $exam->name ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Khóa học</label>
                    <select name="course_id" class="form-select">
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" {{ (old('course_id', $exam->course_id ?? '') == $c->id) ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Ngày thi</label>
                    <input type="date" name="exam_date" class="form-control" value="{{ old('exam_date', $exam->exam_date ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Giờ thi</label>
                    <input type="time" name="exam_time" class="form-control" value="{{ old('exam_time', $exam->exam_time ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Phòng thi</label>
                    <input type="text" name="room" class="form-control" value="{{ old('room', $exam->room ?? '') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Ghi chú</label>
                    <textarea name="note" class="form-control" rows="2">{{ old('note', $exam->note ?? '') }}</textarea>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="{{ route('admin.exams.index') }}" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-success px-4">Lưu lại</button>
            </div>
        </form>
    </div>
</div>
@endsection