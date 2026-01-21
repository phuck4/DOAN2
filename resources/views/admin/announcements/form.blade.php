@extends('admin.layout')
@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold text-primary">{{ isset($announcement) ? 'Cập nhật' : 'Thêm mới' }} Thông báo</h5></div>
    <div class="card-body p-4">
        <form action="{{ isset($announcement) ? route('admin.announcements.update', $announcement->id) : route('admin.announcements.store') }}" method="POST">
            @csrf @if(isset($announcement)) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-bold">Tiêu đề</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title ?? '') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Nội dung</label>
                    <textarea name="content" class="form-control" rows="5" required>{{ old('content', $announcement->content ?? '') }}</textarea>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-success px-4">Lưu lại</button>
            </div>
        </form>
    </div>
</div>
@endsection