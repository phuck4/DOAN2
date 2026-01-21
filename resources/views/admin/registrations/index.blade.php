@extends('admin.layout')

@section('content')
<h2 class="mb-4">Quản lý đơn đăng ký</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow">
    <div class="card-body">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    
                    <th class="ps-4">Học viên</th>
                    <th>Khóa học đăng ký</th>
                    <th>Học phí</th>
                    <th>Ngày đăng ký</th>
                    
                    <th class="text-end pe-4">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $reg)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ $registrations->firstItem() + $loop->index }}
                    </td>
                    
                    <td class="ps-4">
                        <span class="fw-bold">{{ $reg->student->full_name ?? 'Học viên đã xóa' }}</span><br>
                        <small class="text-muted">{{ $reg->student->phone ?? '' }}</small>
                    </td>
                    
                    <td>
                        @if($reg->course)
                            {{ $reg->course->name }}
                        @else
                            <span class="text-danger">Khóa học đã bị xóa</span>
                        @endif
                    </td>
                    
                    <td class="text-danger fw-bold">
                        {{ number_format($reg->course->tuition_fee ?? 0, 0, ',', '.') }} đ
                    </td>
                    
                    <td>{{ \Carbon\Carbon::parse($reg->created_at)->format('H:i d/m/Y') }}</td>
                    
                    <td class="text-end pe-4">
                        @if($reg->status == 'pending')
                            <form action="{{ route('admin.registrations.approve', $reg->id) }}" method="POST" class="d-inline">
                                @csrf @method('PUT')
                                <button type="submit" class="btn btn-sm btn-success me-1">
                                    <i class="bi bi-check-lg"></i> Duyệt
                                </button>
                            </form>
                            
                            <form id="delete-reg-{{ $reg->id }}" action="{{ route('admin.registrations.destroy', $reg->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('delete-reg-{{ $reg->id }}')">
                                    <i class="bi bi-x-circle"></i> Hủy
                                </button>
                            </form>
                        @else
                            <span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Đã duyệt</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $registrations->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection