@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">Quản lý kỳ thi</h3>
    <a href="{{ route('admin.exams.create') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg"></i> Thêm mới</a>
</div>

<div class="card shadow border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th class="ps-4">Tên kỳ thi</th>
                    <th>Khóa học</th>
                    <th>Ngày giờ</th>
                    <th>Phòng thi</th>
                    <th class="text-end pe-4">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($exams as $item)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ $exams->firstItem() + $loop->index }}
                    </td>
                    <td class="ps-4 fw-bold text-primary">{{ $item->name }}</td>
                    <td>{{ $item->course->name ?? '—' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->exam_date)->format('d/m/Y') }} <span class="text-muted">({{ $item->exam_time }})</span></td>
                    <td><span class="badge bg-secondary">{{ $item->room }}</span></td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.exams.edit', $item->id) }}" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.exams.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa kỳ thi này?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-3">{{ $exams->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection