<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    // 1. Hiển thị trang Đăng nhập
    // 1. Hiển thị trang Đăng nhập
public function showLogin()
{
    // ✨ ĐÃ SỬA: Thêm "admin." vào trước vì thư mục auth của bạn nằm trong admin
    return view('admin.auth.login');
}

// 2. Hiển thị trang Đăng ký
public function showRegister()
{
    // ✨ ĐÃ SỬA: Thêm "admin." vào trước vì thư mục auth của bạn nằm trong admin
    return view('admin.auth.register');
}
    // 3. Xử lý logic Đăng nhập chung (Admin & Customer)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email'    => $request->input('email'),
            'password' => $request->input('password')
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('home');
            }
        }

        return redirect()->back()->withErrors([
            'email' => 'Tài khoản hoặc mật khẩu không chính xác.',
        ])->withInput($request->only('email'));
    }

    // 4. Xử lý lưu thông tin Đăng ký tài khoản Customer mới
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.unique' => '⚠️ Địa chỉ email này đã được đăng ký trên hệ thống!',
            'password.min' => '⚠️ Mật khẩu phải chứa ít nhất 6 ký tự!',
            'password.confirmed' => '⚠️ Xác nhận mật khẩu không trùng khớp!'
        ]);

        DB::table('users')->insert([
            'name'              => $request->input('name'),
            'email'             => $request->input('email'),
            'password'          => bcrypt($request->input('password')), // Mã hóa Bcrypt bảo mật
            'role'              => 'customer', // Mặc định gán vai trò khách hàng
            'status'            => 1,          // Trạng thái tài khoản hoạt động
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        return redirect()->route('login')->with('message', '🎉 Đăng ký tài khoản thành công! Mời bạn đăng nhập.');
    }

    // 5. Xử lý Đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Hàm 1: Hiển thị giao diện Form đổi mật khẩu
public function showChangePassword()
{
    return view('admin.auth.change_password');
}

// Hàm 2: Xử lý kiểm tra và cập nhật mật khẩu mới
public function changePassword(Request $request)
{
    // 1. Kiểm tra dữ liệu Form nhập vào
    $request->validate([
        'current_password' => 'required',
        'new_password'     => 'required|string|min:6|confirmed', // 'confirmed' bắt buộc trường nhập lại mật khẩu phải khớp
    ], [
        'current_password.required' => '⚠️ Vui lòng nhập mật khẩu hiện tại!',
        'new_password.required'     => '⚠️ Vui lòng nhập mật khẩu mới!',
        'new_password.min'          => '⚠️ Mật khẩu mới phải từ 6 ký tự trở lên!',
        'new_password.confirmed'    => '⚠️ Xác nhận mật khẩu mới không trùng khớp!'
    ]);

    $user = Auth::user();

    // 2. Dùng Hash::check của Laravel để đối chiếu mật khẩu cũ xem có chuẩn Bcrypt không
    if (!\Illuminate\Support\Facades\Hash::check($request->input('current_password'), $user->password)) {
        return redirect()->back()->withErrors(['current_password' => '⚠️ Mật khẩu hiện tại không chính xác!']);
    }

    // 3. Tiến hành cập nhật mật khẩu mới đã băm Bcrypt vào bảng users
    DB::table('users')->where('id', $user->id)->update([
        'password'   => bcrypt($request->input('new_password')),
        'updated_at' => now()
    ]);

    return redirect()->back()->with('message', '🎉 Đổi mật khẩu tài khoản thành công! ✅');
}
}
