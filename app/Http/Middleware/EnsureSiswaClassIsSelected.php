<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Classes;

class EnsureSiswaClassIsSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $activeClassId = session('siswa_active_class_id');
        $user = Auth::user();

        // 1. Jika session belum ada, cari dari DB class_user yang statusnya is_active = 1
        if (!$activeClassId && $user) {
            $activeRecord = DB::table('class_user')
                ->where('user_id', $user->id)
                ->where('is_active', true)
                ->first();

            if ($activeRecord && Classes::where('id', $activeRecord->class_id)->exists()) {
                $activeClassId = $activeRecord->class_id;
                session(['siswa_active_class_id' => $activeClassId]);
            }
        }

        if (!$activeClassId || !Classes::where('id', $activeClassId)->exists()) {
            session()->forget('siswa_active_class_id');

            if ($request->routeIs('siswa.select-class') || $request->is('siswa/select-class')) {
                return $next($request);
            }

            return redirect()->route('siswa.select-class');
        }

        return $next($request);
    }
}