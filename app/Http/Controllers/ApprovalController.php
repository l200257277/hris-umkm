<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->query('cari');
        $status = $request->query('status');

        $pengajuan = LeaveRequest::with(['user', 'leaveType'])
            ->when($cari, fn ($query) => $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$cari}%")))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.cuti.index', compact('pengajuan', 'cari', 'status'));
    }

    public function setujui(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        abort_unless($leaveRequest->status === 'Menunggu', 403);
        $data = $request->validate(['catatan_admin' => ['nullable', 'string', 'max:500']]);

        $sisa = $leaveRequest->user->sisaCuti($leaveRequest->leaveType, $leaveRequest->tanggal_mulai->year);

        if ($leaveRequest->jumlah_hari > $sisa) {
            return back()->with('gagal', "Sisa cuti tidak cukup (sisa {$sisa} hari).");
        }

        $leaveRequest->update($data + ['status' => 'Disetujui']);

        return back()->with('sukses', 'Pengajuan disetujui.');
    }

    public function tolak(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        abort_unless($leaveRequest->status === 'Menunggu', 403);
        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:500']]);

        $leaveRequest->update($data + ['status' => 'Ditolak']);

        return back()->with('sukses', 'Pengajuan ditolak.');
    }
}