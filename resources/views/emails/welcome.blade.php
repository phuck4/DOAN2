<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;">
        <h2 style="color: #3324be;">Chào mừng đến với Trung tâm Ngoại ngữ!</h2>
        <p>Xin chào <strong>{{ $user->full_name }}</strong>,</p>
        <p>Bạn vừa đăng ký tài khoản thành công. Dưới đây là thông tin của bạn:</p>
        <ul>
            <li><strong>Tên đăng nhập:</strong> {{ $user->username }}</li>
            <li><strong>Email:</strong> {{ $user->email }}</li>
        </ul>
        <p>Vui lòng giữ kín thông tin này.</p>
        <hr>
        <p style="font-size: 12px; color: #777;">Email này được gửi tự động. Vui lòng không trả lời.</p>
    </div>
</body>
</html>