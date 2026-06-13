<?php

namespace App\Http\Middleware;

use App\Models\Api\UserTernak;
use Closure;
use Illuminate\Http\Request;

class ApiAuthSha1
{
    public function handle(Request $request, Closure $next)
    {
        $userId  = $request->header('X-User-Id')  ?? $request->input('user_id');
        $passId  = $request->header('X-Pass-Id')  ?? $request->input('pass_id');

        if (!$userId || !$passId) {
            return response()->json(['msg' => 'Credentials tidak ditemukan'], 401);
        }

        // pass_id di tbl_user sudah tersimpan sebagai SHA1
        $user = UserTernak::where('user_id', $userId)
            ->where('pass_id', sha1($passId))
            ->where('status_user', 'Aktif')
            ->first();

        if (!$user) {
            return response()->json(['msg' => 'Unauthorized — user_id atau pass_id salah'], 401);
        }

        // Simpan user ke request agar bisa dipakai di controller
        $request->merge(['_auth_user' => $user]);

        return $next($request);
    }
}