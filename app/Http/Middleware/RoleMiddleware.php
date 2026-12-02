<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware Phân quyền theo Vai trò RBAC (Phụ trách: Điền)
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $isApi = $request->expectsJson() || $request->is('api/*');
        $user = $request->user();
        if (!$user) {
            if ($isApi) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        if (!$user->is_active) {
            if ($request->hasSession()) {
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            if ($isApi) {
                return response()->json(['message' => 'Forbidden: Tài khoản của bạn đã bị tạm khóa.'], 403);
            }
            return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị tạm khóa.');
        }

        if (!in_array($user->role, $roles, true)) {
            if ($isApi) {
                return response()->json(['message' => 'Forbidden: Bạn không có quyền truy cập tài nguyên này.'], 403);
            }
            abort(403, 'Bạn không có quyền truy cập khu vực này (RBAC Protected).');
        }

        return $next($request);
    }
}
