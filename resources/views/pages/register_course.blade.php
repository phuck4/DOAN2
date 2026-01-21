@extends('layout')

@section('content')

<style>
  /* Background Gradient nhẹ nhàng */
  .register-page-bg {
    background: linear-gradient(135deg, #e3f2fd 0%, #f8f9fa 100%);
    min-height: 80vh;
    padding: 3rem 0;
  }

  /* Hiệu ứng thẻ Card */
  .register-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    animation: fadeInUp 0.6s ease;
    overflow: hidden;
  }

  /* Input Style hiện đại */
  .input-modern {
    border: 2px solid #f1f1f1;
    border-radius: 12px;
    padding: 12px 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
  }
  .input-modern:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
    outline: none;
  }

  /* Nút bấm Hover */
  .btn-gradient {
    background: linear-gradient(45deg, #0d6efd, #0099ff);
    border: none;
    color: white;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .btn-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
    color: white;
  }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<div class="register-page-bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary text-uppercase letter-spacing-1">Đăng ký học trực tuyến</h2>
                    <p class="text-muted">Điền thông tin bên dưới để giữ chỗ khóa học bạn yêu thích</p>
                </div>

                <div class="register-card p-4 p-md-5">
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('registration.store') }}" method="POST" id="registerForm">
                        @csrf
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Họ và tên</label>
                                <input type="text" name="full_name" class="form-control input-modern" 
                                       value="{{ old('full_name', $student->full_name ?? Auth::user()->full_name) }}" 
                                       placeholder="Nhập họ tên của bạn" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Email nhận thông báo</label>
                                <input type="email" name="email" class="form-control input-modern" 
                                       value="{{ old('email', $student->email ?? Auth::user()->email) }}" 
                                       placeholder="example@gmail.com" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control input-modern" 
                                       value="{{ old('phone', $student->phone ?? Auth::user()->phone) }}" 
                                       placeholder="0909..." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Địa chỉ</label>
                                <input type="text" name="address" class="form-control input-modern" 
                                       value="{{ old('address', $student->address ?? '') }}" 
                                       placeholder="Số nhà, Phường, Tỉnh...">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold text-primary text-uppercase">Chọn khóa học đăng ký</label>
                                <div class="position-relative">
                                    <select name="course_id" class="form-select input-modern" style="height: 55px;" required>
                                        <option value="">-- Vui lòng chọn khóa học --</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" 
                                                {{ (old('course_id') == $course->id || (isset($selectedCourseId) && $selectedCourseId == $course->id)) ? 'selected' : '' }}>
                                                {{ $course->name }} - Học phí: {{ number_format($course->tuition_fee) }}đ (KG: {{ \Carbon\Carbon::parse($course->start_date)->format('d/m/Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn btn-gradient btn-lg w-100 py-3 rounded-pill fw-bold shadow">
                                    <i class="fa fa-paper-plane me-2"></i> GỬI ĐĂNG KÝ NGAY
                                </button>
                                <p class="mt-3 mb-0 text-muted small">
                                    <i class="fa fa-lock me-1"></i> Thông tin của bạn được bảo mật tuyệt đối.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#0d6efd'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Thất bại',
                text: "{{ session('error') }}",
                confirmButtonColor: '#dc3545'
            });
        @endif
    });
</script>

@endsection