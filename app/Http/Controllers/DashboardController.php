<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $ringkasan = [
            'Jumlah Karyawan' => User::where('role', 'karyawan')->count(),
            'Menunggu Persetujuan' => LeaveRequest::where('status', 'Menunggu')->count(),
            'Disetujui' => LeaveRequest::where('status', 'Disetujui')->count(),
        ];

        return view('admin.dashboard', compact('ringkasan'));
    }

    public function karyawan(Request $request): View
    {
        $milikSaya = $request->user()->leaveRequests();

        $ringkasan = [
            'Menunggu' => (clone $milikSaya)->where('status', 'Menunggu')->count(),
            'Disetujui' => (clone $milikSaya)->where('status', 'Disetujui')->count(),
            'Ditolak' => (clone $milikSaya)->where('status', 'Ditolak')->count(),
        ];

        return view('karyawan.dashboard', compact('ringkasan'));
    }
}