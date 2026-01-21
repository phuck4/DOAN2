@extends('admin.layout')

@section('content')
<h2 class="mb-4">Danh sách học viên</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="text-center" width="5%">STT</th>
                    <th>Họ và tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Tài khoản liên kết</th>
                    <th>Ngày tham gia</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $st)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ $students->firstItem() + $loop->index }}
                    </td>
                    <td class="fw-bold text-primary">{{ $st->full_name }}</td>
                    <td>{{ $st->email }}</td>
                    <td>{{ $st->phone }}</td>
                    <td>
                        @if($st->user)
                            <span class="badge bg-info text-dark">{{ $st->user->username }}</span>
                        @else
                            <span class="badge bg-secondary">Chưa có tài khoản</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($st->created_at)->format('d/m/Y') }}</td>
                    <td>
                        <form action="{{ route('admin.students.destroy', $st->id) }}" method="POST" 
                              onsubmit="return confirm('CẢNH BÁO: Xóa học viên này sẽ xóa luôn tài khoản đăng nhập và lịch sử đăng ký học của họ. Bạn có chắc chắn không?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $students->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection