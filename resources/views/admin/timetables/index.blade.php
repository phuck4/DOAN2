@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">Thời khóa biểu</h3>
    <a href="{{ route('admin.timetables.create') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg"></i> Thêm mới</a>
</div>

<div class="card shadow border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th class="ps-4">Ngày học</th>
                    <th>Thời gian</th>
                    <th>Lớp</th>
                    <th>Nội dung</th>
                    <th class="text-end pe-4">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($timetables as $item)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ $timetables->firstItem() + $loop->index }}
                    </td>
                    <td class="ps-4 fw-bold">{{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }}</td>
                    <td><span class="badge bg-warning text-dark">{{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }}</span></td>
                    <td>{{ $item->class->name ?? '—' }}</td>
                    <td>{{ $item->content }}</td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.timetables.edit', $item->id) }}" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.timetables.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa lịch này?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-3">{{ $timetables->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection