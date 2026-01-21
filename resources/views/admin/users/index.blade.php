@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">Quản lý tài khoản</h3>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg"></i> Thêm mới</a>
</div>

<div class="card shadow border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th class="ps-4">Username</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Quyền</th>
                    <th class="text-end pe-4">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $item)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ $users->firstItem() + $loop->index }}
                    </td>
                    <td class="ps-4 fw-bold">{{ $item->username }}</td>
                    <td>{{ $item->full_name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>
                        @if($item->role == 'admin')
                            <span class="badge bg-danger">Quản trị</span>
                        @else
                            <span class="badge bg-primary">Học viên</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.users.edit', $item->id) }}" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.users.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa tài khoản này?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-3">{{ $users->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection