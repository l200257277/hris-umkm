<?php

namespace App\Http\Controllers;

use Illuminate\Validation\ValidationException;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $pengajuan = $request->user()->leaveRequests()
            ->with('leaveType')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(5)
            ->withQueryString();

        $jenisCuti = LeaveType::orderBy('id')->get();

        return view('karyawan.cuti.index', compact('pengajuan', 'status', 'jenisCuti'));
    }

    public function create(): View
    {
        $jenisCuti = LeaveType::orderBy('nama')->get();

        return view('karyawan.cuti.create', compact('jenisCuti'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->leaveRequests()->create($this->validasi($request));

        return redirect()->route('karyawan.cuti.index')->with('sukses', 'Pengajuan cuti terkirim.');
    }

    public function edit(Request $request, LeaveRequest $leaveRequest): View
    {
        $this->pastikanBolehUbah($request, $leaveRequest);
        $jenisCuti = LeaveType::orderBy('nama')->get();

        return view('karyawan.cuti.edit', compact('leaveRequest', 'jenisCuti'));
    }

    public function update(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->pastikanBolehUbah($request, $leaveRequest);
        $leaveRequest->update($this->validasi($request, $leaveRequest));

        return redirect()->route('karyawan.cuti.index')->with('sukses', 'Pengajuan diubah.');
    }

    public function destroy(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->pastikanBolehUbah($request, $leaveRequest);
        $leaveRequest->delete();

        return redirect()->route('karyawan.cuti.index')->with('sukses', 'Pengajuan dibatalkan.');
    }

    // hanya pemilik, dan hanya selama masih Menunggu
    private function pastikanBolehUbah(Request $request, LeaveRequest $leaveRequest): void
    {
        abort_unless($leaveRequest->user_id === $request->user()->id, 403);
        abort_unless($leaveRequest->status === 'Menunggu', 403);
    }

    private function validasi(Request $request, ?LeaveRequest $leaveRequest = null): array
    {
        $data = $request->validate([
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'alasan' => ['required', 'string', 'max:500'],
        ]);

        $data['jumlah_hari'] = (int) Carbon::parse($data['tanggal_mulai'])
            ->diffInDays(Carbon::parse($data['tanggal_selesai'])) + 1;

        // tanggal bentrok dengan pengajuan lain yang Menunggu atau Disetujui
        $bentrok = $request->user()->leaveRequests()
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->when($leaveRequest, fn ($q) => $q->where('id', '!=', $leaveRequest->id))
            ->whereDate('tanggal_mulai', '<=', $data['tanggal_selesai'])
            ->whereDate('tanggal_selesai', '>=', $data['tanggal_mulai'])
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'tanggal_mulai' => 'Tanggal bentrok dengan pengajuan lain.',
            ]);
        }

        // jumlah hari tidak boleh melebihi sisa cuti
        $jenis = LeaveType::findOrFail($data['leave_type_id']);
        $sisa = $request->user()->sisaCuti($jenis, Carbon::parse($data['tanggal_mulai'])->year);

        if ($data['jumlah_hari'] > $sisa) {
            throw ValidationException::withMessages([
                'tanggal_selesai' => "Melebihi sisa cuti (sisa {$sisa} hari).",
            ]);
        }
        
        return $data;
    }
}