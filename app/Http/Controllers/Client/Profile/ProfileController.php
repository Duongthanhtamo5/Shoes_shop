<?php

// 🔥 ĐÃ CẬP NHẬT: Khai báo namespace chứa thư mục Profile riêng biệt
namespace App\Http\Controllers\Client\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'phone' => 'required|string|max:15',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ], [
            'email.unique' => 'Địa chỉ email này đã có tài khoản khác sử dụng!',
        ]);

        $updateData = [
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'updated_at' => now()
        ];

        if ($request->filled('current_password') || $request->filled('new_password')) {
            if (!Hash::check($request->input('current_password'), $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác!']);
            }

            $request->validate([
                'new_password' => 'required|string|min:6|confirmed',
            ], [
                'new_password.confirmed' => 'Xác nhận mật khẩu mới không trùng khớp!',
                'new_password.min' => 'Mật khẩu mới phải từ 6 ký tự trở lên!'
            ]);

            $updateData['password'] = Hash::make($request->input('new_password'));
        }

        DB::table('users')->where('id', $user->id)->update($updateData);

        return redirect()->back()->with('success', 'Cập nhật thông tin tài khoản thành công!');
    }
}
