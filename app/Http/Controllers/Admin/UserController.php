<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    public function index() {
        $users = User::orderBy('id', 'desc')->paginate(10);
        return view('admin.users.index', compact('users'));
    }
    public function create() { return view('admin.users.form'); }
    
    public function store(Request $request) {
        $data = $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'full_name' => 'required', 'email' => 'required|email|unique:users',
            'phone' => 'required', 'role' => 'required'
        ]);
        $data['password'] = Hash::make($request->password);
        User::create($data);
        return redirect()->route('admin.users.index')->with('success', 'Tạo tài khoản thành công!');
    }
    public function edit($id) {
        $user = User::findOrFail($id);
        return view('admin.users.form', compact('user'));
    }
    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'full_name' => 'required', 'email' => 'required|email|unique:users,email,'.$id,
            'phone' => 'required', 'role' => 'required'
        ]);
        if($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'Cập nhật tài khoản thành công!');
    }
    public function destroy($id) {
        User::destroy($id);
        return back()->with('success', 'Đã xóa tài khoản!');
    }
}