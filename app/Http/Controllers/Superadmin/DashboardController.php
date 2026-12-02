<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function exportUsers()
    {
        Gate::authorize('access-superadmin');

        $fileName = 'users_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Nama', 'Email', 'Role', 'Tanggal Terdaftar']);

            User::select('id', 'name', 'email', 'role', 'created_at')->chunk(200, function ($users) use ($handle) {
                foreach ($users as $user) {
                    fputcsv($handle, [$user->id, $user->name, $user->email, $user->role, $user->created_at]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}