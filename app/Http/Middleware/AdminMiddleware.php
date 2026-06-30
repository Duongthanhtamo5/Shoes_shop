<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Xử lý bộ lọc quyền Admin tối giản.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Kiểm tra nếu người dùng chưa đăng nhập, đá về trang login
        if (!Auth::check()) {
            return redirect()->route('login')->with('message', '⚠️ Vui lòng đăng nhập tài khoản trước!');
        }

        // 2. Lấy thông tin tài khoản hiện tại từ bảng users
        $user = Auth::user();

        // 3. Chỉ cho phép duy nhất vai trò 'admin' đi tiếp
        if ($user->role === 'admin') {
            return $next($request);
        }

        // 4. Nếu là Customer hoặc các vai trò khác, chặn lại và đẩy về trang chủ Client
        return redirect()->route('home')->with('message', '⚠️ Tài khoản của bạn không có quyền truy cập khu vực này!');
    }
}
