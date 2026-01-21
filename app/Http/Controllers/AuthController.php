<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Student;
use App\Mail\WelcomeEmail;

class AuthController extends Controller
{
    // 1. Hiển thị Form Đăng nhập
    public function showLoginForm() {
        if (Auth::check()) return redirect()->route('home');
        return view('auth.login');
    }

    // 2. Xử lý Đăng nhập ( Email và Username)
    public function login(Request $request) {
        $input = $request->login_id;
        $password = $request->password;

        // Kiểm tra người dùng nhập Email hay Username
        $fieldType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$fieldType => $input, 'password' => $password])) {
            $request->session()->regenerate();
            
            // Kiểm tra quyền để chuyển hướng
            if (Auth::user()->role === 'admin') return redirect()->route('admin.dashboard');
            return redirect()->route('home');
        }

        return back()->with('error', 'Sai tên đăng nhập hoặc mật khẩu.')->withInput();
    }

    // 3. Hiển thị Form Đăng ký
    public function showRegisterForm() {
        if (Auth::check()) return redirect()->route('home');
        return view('auth.register');
    }

    // 4. Xử lý Đăng ký
    public function register(Request $request) {
        $request->validate([
            'username' => 'required|unique:users|min:4|alpha_dash',
            'full_name' => ['required', 'regex:/^[\pL\s]+$/u'],
            'email' => 'required|email|unique:users',
            'phone' => ['required', 'regex:/^[0-9]{10}$/'],
            'password' => [
                'required',
                'min:8',
                'max:16',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
        ], [
            // Thông báo lỗi tiếng Việt
            'username.unique' => 'Tên đăng nhập đã tồn tại.',
            'full_name.regex' => 'Họ tên chỉ được chứa chữ cái.',
            'phone.regex' => 'Số điện thoại phải gồm đúng 10 chữ số.',
            'password.regex' => 'Mật khẩu của bạn phải dài từ 8 đến 16 ký tự, phải chứa ít nhất 1 ký tự viết hoa, 1 ký tự viết thường, 1 ký tự số và 1 ký tự đặc biệt.',
            'password.confirmed' => 'Mật khẩu không khớp.',
            'email.unique' => 'Email này đã được sử dụng.'
        ]);

        // Tạo User
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'user'
        ]);

        // Tạo Hồ sơ học viên
        Student::create([
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => 'Cập nhật sau'
        ]);

        // Gửi mail chào mừng
        try {
            Mail::to($user->email)->send(new WelcomeEmail($user));
        } catch (\Exception $e) {}

        // Đăng nhập luôn
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Đăng ký thành công.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}