@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">Quản lý lớp lọc</h3>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg"></i> Thêm lới</a>
</div>

<div class="card shadow border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th class="ps-4">Tên lớp</th>
                    <th>Khóa học</th>
                    <th>Lịch học</th>
                    <th>Giáo viên</th>
                    <th class="text-end pe-4">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($classes as $item)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ $classes->firstItem() + $loop->index }}
                    </td>
                    <td class="ps-4 fw-bold text-primary">{{ $item->name }}</td>
                    <td>{{ $item->course->name ?? '—' }}</td>
                    <td><span class="badge bg-info text-dark">{{ $item->schedule }}</span></td>
                    <td>{{ $item->teacher }}</td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.classes.edit', $item->id) }}" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.classes.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa lớp này?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-3">{{ $classes->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection