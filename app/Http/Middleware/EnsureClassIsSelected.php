<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Classes;

class EnsureClassIsSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $activeClassId = session('active_class_id');
        if (!$activeClassId) {
            return redirect()->route('admin.select-class')
                ->with('warning', 'Silakan pilih kelas aktif terlebih dahulu.');
        }
        $classExists = Classes::where('id', $activeClassId)->exists();

        if (!$classExists) {
            session()->forget('active_class_id');
            session()->flash('danger', 'Kelas yang Anda pilih sebelumnya telah dihapus oleh Superadmin. Silakan pilih kelas lain.');

            return redirect()->route('admin.select-class');
        }

        return $next($request);
    }
}