<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Mail\SendResetCode;
use App\Mail\PasswordChanged;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    // 1. Hiển thị giao diện
    public function showLinkRequestForm()
    {
        return view('auth.forgot_password');
    }

    // 2. Gửi mã xác nhận
    public function sendCode(Request $request)
    {
        $request->validate(['input' => 'required']);

        // Tìm user theo email hoặc username
        $input = $request->input;
        $user = User::where('email', $input)->orWhere('username', $input)->first();

        if (!$user) {
            return response()->json(['ok' => false, 'msg' => 'Không tìm thấy tài khoản.']);
        }

        // Tạo mã 6 số
        $code = rand(100000, 999999);

        // Lưu vào bảng password_resets (Xóa mã cũ nếu có)
        DB::table('password_resets')->where('email', $user->email)->delete();
        DB::table('password_resets')->insert([
            'email' => $user->email,
            'token' => $code, // Dùng cột token để lưu code
            'created_at' => Carbon::now()
        ]);

        // Gửi mail
        try {
            Mail::to($user->email)->send(new SendResetCode($code, $user->full_name));
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'msg' => 'Lỗi gửi mail: ' . $e->getMessage()]);
        }

        // Ẩn email để bảo mật (v..v..@gmail.com)
        $hiddenEmail = substr($user->email, 0, 2) . '***@' . explode('@', $user->email)[1];

        return response()->json(['ok' => true, 'msg' => "Mã đã gửi đến $hiddenEmail", 'email' => $user->email]);
    }

    // 3. Xác thực mã
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|numeric|digits:6'
        ]);

        $check = DB::table('password_resets')
                    ->where('email', $request->email)
                    ->where('token', $request->code)
                    ->where('created_at', '>', Carbon::now()->subMinutes(10)) // Hết hạn sau 10p
                    ->first();

        if ($check) {
            return response()->json(['ok' => true, 'msg' => 'Mã hợp lệ']);
        }

        return response()->json(['ok' => false, 'msg' => 'Mã không đúng hoặc đã hết hạn']);
    }

    // 4. Đổi mật khẩu
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required',
            'password' => [
                'required',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ]
        ], [
            'password.regex' => 'Mật khẩu phải có chữ hoa, thường, số và ký tự đặc biệt.'
        ]);

        // Kiểm tra lại mã lần cuối cho chắc
        $check = DB::table('password_resets')
                    ->where('email', $request->email)
                    ->where('token', $request->code)
                    ->first();

        if (!$check) return response()->json(['ok' => false, 'msg' => 'Yêu cầu không hợp lệ']);

        // Cập nhật mật khẩu
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Xóa mã đã dùng
        DB::table('password_resets')->where('email', $request->email)->delete();

        // Gửi mail cảnh báo (Kèm thông tin thiết bị)
        $info = [
            'ip' => $request->ip(),
            'browser' => $request->header('User-Agent'),
            'time' => Carbon::now()->format('d/m/Y H:i:s')
        ];
        
        try {
            Mail::to($user->email)->send(new PasswordChanged($info));
        } catch (\Exception $e) {}

        return response()->json(['ok' => true, 'msg' => 'Đổi mật khẩu thành công!']);
    }
}