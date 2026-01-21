@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Quản lý khóa học</h2>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm khóa học mới
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th width="15%">Hình ảnh</th>
                    <th width="30%">Tên khóa học</th>
                    <th width="15%">Học phí</th>
                    <th width="15%">Trạng thái</th>
                    <th width="20%">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ $courses->firstItem() + $loop->index }}
                    </td>
                    <td>
                        <img src="{{ $course->image ?? 'https://via.placeholder.com/100' }}" 
                             class="img-thumbnail" style="width: 80px; height: 50px; object-fit: cover;">
                    </td>
                    <td class="fw-bold">{{ $course->name }}</td>
                    <td class="text-danger">{{ number_format($course->tuition_fee, 0, ',', '.') }} đ</td>
                    <td>
                        @if($course->status == 'open')
                            <span class="badge bg-success">Đang mở</span>
                        @else
                            <span class="badge bg-warning text-dark">Sắp mở</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i> Sửa
                        </a>
                        
                        <form id="delete-course-{{ $course->id }}" action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="d-inline">
                            @csrf 
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('delete-course-{{ $course->id }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $courses->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection