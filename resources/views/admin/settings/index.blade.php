@extends('admin.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-header bg-primary text-white p-4 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="bi bi-gear-fill me-2"></i> Cấu hình nội dung thông báo</h5>
            </div>
            <div class="card-body p-5">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="marquee" class="form-label fw-bold text-uppercase text-secondary small">
                            Nội dung:
                        </label>
                        <textarea class="form-control" id="marquee" name="marquee_text" rows="4" placeholder="Nhập thông báo hiển thị trên trang chủ...">{{ $marquee->value }}</textarea>
                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle"></i> Dòng chữ này sẽ xuất hiện trên thanh xanh dương ở đầu trang chủ.
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">
                            <i class="bi bi-save me-2"></i> Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection