<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khôi phục mật khẩu</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* 1. CẤU TRÚC NỀN VÀ KHUNG */
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .reset-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: flex;
            min-height: 550px;
        }

        /* 2. CỘT TRÁI: ẢNH MINH HỌA */
        .reset-left {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1614064641938-3e821efd8536?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80') center/cover no-repeat;
            position: relative;
            display: none; /* Ẩn trên mobile */
        }
        .reset-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to bottom, rgba(13, 110, 253, 0.85), rgba(13, 110, 253, 0.6));
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            color: white; text-align: center; padding: 30px;
        }

        /* 3. CỘT PHẢI: FORM */
        .reset-right {
            flex: 1.2;
            padding: 50px 40px;
            display: flex; flex-direction: column; justify-content: center;
            position: relative;
        }

        @media (min-width: 992px) { .reset-left { display: block; } }

        /* 4. CÁC THÀNH PHẦN FORM */
        .step-container { display: none; animation: fadeIn 0.5s ease; }
        .step-container.active { display: block; }
        
        .form-control {
            background: #f8f9fa; border: 2px solid #eee; padding: 12px 15px; border-radius: 12px; transition: 0.3s;
        }
        .form-control:focus {
            border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1); background: white;
        }
        
        .btn-action {
            background: #0d6efd; color: white; border: none; padding: 14px; width: 100%;
            border-radius: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;
            margin-top: 20px; transition: 0.3s;
        }
        .btn-action:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3); background: #0b5ed7; }
        .btn-action:disabled { background: #ccc; transform: none; cursor: not-allowed; }

        /* OTP INPUT */
        .otp-group { display: flex; gap: 10px; justify-content: center; margin: 30px 0; }
        .otp-input {
            width: 50px; height: 55px; text-align: center; font-size: 1.5rem; font-weight: bold;
            border: 2px solid #e0e0e0; border-radius: 12px; background: #fff; transition: 0.2s;
        }
        .otp-input:focus { border-color: #0d6efd; outline: none; transform: translateY(-5px); box-shadow: 0 10px 20px rgba(13, 110, 253, 0.15); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="reset-card">
    <div class="reset-left">
        <div class="reset-overlay">
            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
                <i class="fa fa-shield-alt fa-3x"></i>
            </div>
            <h3 class="fw-bold">Quên mật khẩu?</h3>
            <p class="opacity-75 mt-2">Đừng lo lắng! Chỉ cần vài bước đơn giản để lấy lại quyền truy cập tài khoản của bạn.</p>
        </div>
    </div>

    <div class="reset-right">
        
        <div id="step1" class="step-container active">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary mb-1">Xác thực tài khoản</h3>
                <p class="text-muted small">Nhập email hoặc tên đăng nhập để nhận mã.</p>
            </div>
            <div class="mb-3">
                <label class="fw-bold text-secondary small mb-1">Email / Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="fa fa-user text-muted"></i></span>
                    <input type="text" id="inputIdentity" class="form-control border-start-0 ps-0" placeholder="Nhập thông tin..." onkeypress="checkEnter(event, 'btnSend')">
                </div>
                <div class="text-danger small mt-2 fw-bold" id="err1"></div>
            </div>
            <button class="btn-action" onclick="sendCode()" id="btnSend">Gửi mã xác nhận <i class="fa fa-paper-plane ms-2"></i></button>
        </div>

        <div id="step2" class="step-container">
            <div class="text-center mb-2">
                <h3 class="fw-bold text-primary">Nhập mã OTP</h3>
                <p class="text-muted small mb-0">Mã 6 số đã được gửi đến:</p>
                <strong class="text-dark" id="maskedEmail"></strong>
            </div>
            
            <div class="otp-group" id="otpGroup">
                <input type="tel" class="otp-input" maxlength="1"><input type="tel" class="otp-input" maxlength="1"><input type="tel" class="otp-input" maxlength="1"><input type="tel" class="otp-input" maxlength="1"><input type="tel" class="otp-input" maxlength="1"><input type="tel" class="otp-input" maxlength="1">
            </div>
            
            <div class="text-danger small text-center mb-3 fw-bold" id="err2"></div>
            <button class="btn-action" onclick="verifyCode()" id="btnVerify">Xác thực ngay</button>
            
            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Chưa nhận được mã?</p>
                <a id="linkResend" class="resend-link text-decoration-none fw-bold text-primary" onclick="resendCode()" style="cursor: pointer;">Gửi lại mã</a>
                <span id="timer" class="text-danger small ms-1 fw-bold" style="display:none;">(60s)</span>
            </div>
        </div>

        <div id="step3" class="step-container">
            <div class="text-center mb-4">
                <div class="text-success mb-3"><i class="fa fa-check-circle fa-3x"></i></div>
                <h3 class="fw-bold text-dark">Thiết lập mật khẩu mới</h3>
            </div>

            <div class="mb-3 position-relative">
                <label class="fw-bold text-secondary small mb-1">Mật khẩu mới</label>
                <input type="password" id="newPass" class="form-control" placeholder="••••••••" onkeypress="checkEnter(event, 'btnReset')">
                <i class="fa fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted cursor-pointer" onclick="togglePass(this, 'newPass')" style="cursor: pointer; margin-top: 12px;"></i>
            </div>
            
            <div class="alert alert-light border small text-muted">
                <ul class="mb-0 ps-3">
                    <li>Tối thiểu 8 ký tự</li>
                    <li>Chữ hoa, thường, số & ký tự đặc biệt</li>
                </ul>
            </div>

            <div class="text-danger small mb-2 fw-bold" id="err3"></div>
            <button class="btn-action" onclick="resetPass()" id="btnReset">Đổi mật khẩu</button>
        </div>

        <div class="text-center mt-auto pt-4">
            <a href="{{ route('login') }}" class="text-decoration-none text-secondary small fw-bold hover-underline">
                <i class="fa fa-arrow-left me-1"></i> Quay lại đăng nhập
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    let userEmail = '';
    let userCode = '';

    function checkEnter(event, btnId) {
        if (event.key === "Enter") { event.preventDefault(); document.getElementById(btnId).click(); }
    }

    const otpInputs = document.querySelectorAll('.otp-input');
    otpInputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            let val = e.target.value.replace(/[^0-9]/g, '');
            if (val.length > 0) {
                e.target.value = val.substring(0, 1);
                if (index < otpInputs.length - 1) otpInputs[index + 1].focus();
            } else { e.target.value = ''; }
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) otpInputs[index - 1].focus();
            if (e.key === 'Enter') document.getElementById('btnVerify').click();
        });
        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasteData = (e.clipboardData || window.clipboardData).getData('text');
            const digits = pasteData.replace(/[^0-9]/g, '').split('');
            if (digits.length > 0) {
                otpInputs.forEach((inp, i) => {
                    if (i >= index && digits.length > 0) {
                        inp.value = digits.shift();
                        if (i < otpInputs.length - 1) otpInputs[i + 1].focus(); else inp.focus();
                    }
                });
            }
        });
    });

    async function sendRequest(url, data) {
        const token = document.querySelector('meta[name="csrf-token"]').content;
        const res = await fetch(url, {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify(data)
        });
        return await res.json();
    }

    async function sendCode() {
        const input = document.getElementById('inputIdentity').value;
        if(!input) return document.getElementById('err1').innerText = 'Vui lòng nhập thông tin';
        
        const btn = document.getElementById('btnSend');
        btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang gửi...';

        const data = await sendRequest('{{ route("password.send") }}', { input });
        
        if(data.ok) {
            userEmail = data.email;
            document.getElementById('maskedEmail').innerText = data.email.replace(/(.{2})(.*)(@.*)/, "$1***$3");
            switchStep('step2');
            setTimeout(() => { otpInputs[0].focus(); }, 300);
            startResendTimer();
        } else {
            document.getElementById('err1').innerText = data.msg;
            btn.disabled = false; btn.innerHTML = 'Gửi Mã Xác Nhận <i class="fa fa-paper-plane ms-2"></i>';
        }
    }

    async function resendCode() {
        if(document.getElementById('linkResend').classList.contains('disabled')) return;
        const link = document.getElementById('linkResend');
        link.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang gửi...';
        link.classList.add('disabled');

        const data = await sendRequest('{{ route("password.send") }}', { input: userEmail });

        if(data.ok) {
            Swal.fire({ icon: 'success', title: 'Đã gửi lại!', text: 'Mã xác nhận mới đã được gửi.', timer: 2000, showConfirmButton: false });
            otpInputs.forEach(i => i.value = ''); otpInputs[0].focus(); startResendTimer();
        } else {
            Swal.fire({ icon: 'error', title: 'Lỗi', text: data.msg });
            link.innerHTML = 'Gửi lại mã?'; link.classList.remove('disabled');
        }
    }

    function startResendTimer() {
        let timeLeft = 60;
        const link = document.getElementById('linkResend');
        const timerSpan = document.getElementById('timer');
        link.classList.add('disabled'); link.innerHTML = 'Gửi lại mã?'; timerSpan.style.display = 'inline';
        const countdown = setInterval(() => {
            timeLeft--; timerSpan.innerText = `(${timeLeft}s)`;
            if (timeLeft <= 0) { clearInterval(countdown); timerSpan.style.display = 'none'; link.classList.remove('disabled'); }
        }, 1000);
    }

    async function verifyCode() {
        const code = Array.from(otpInputs).map(i => i.value).join('');
        if(code.length < 6) return document.getElementById('err2').innerText = 'Vui lòng nhập đủ 6 số';
        const btn = document.getElementById('btnVerify');
        btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang kiểm tra...';
        const data = await sendRequest('{{ route("password.verify") }}', { email: userEmail, code });
        if(data.ok) {
            userCode = code; switchStep('step3'); setTimeout(() => { document.getElementById('newPass').focus(); }, 300);
        } else {
            document.getElementById('err2').innerText = data.msg;
            btn.disabled = false; btn.innerText = 'Xác Thực Ngay';
        }
    }

    async function resetPass() {
        const password = document.getElementById('newPass').value;
        const btn = document.getElementById('btnReset');
        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
        if(!regex.test(password)) return document.getElementById('err3').innerText = 'Mật khẩu chưa đủ mạnh';
        btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang cập nhật...';
        const data = await sendRequest('{{ route("password.update") }}', { email: userEmail, code: userCode, password });
        if(data.ok) {
            Swal.fire({ icon: 'success', title: 'Thành công!', text: 'Mật khẩu đã được đổi.', confirmButtonText: 'Đăng nhập ngay', confirmButtonColor: '#0d6efd' })
            .then(() => { window.location.href = '{{ route("login") }}'; });
        } else {
            document.getElementById('err3').innerText = data.msg;
            btn.disabled = false; btn.innerText = 'Đổi mật khẩu';
        }
    }

    function switchStep(stepId) {
        document.querySelectorAll('.step-container').forEach(el => el.classList.remove('active'));
        document.getElementById(stepId).classList.add('active');
    }

    function togglePass(icon, inputId) {
        const input = document.getElementById(inputId);
        if(input.type === 'password') { input.type = 'text'; icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
        else { input.type = 'password'; icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
    }
</script>

</body>
</html>