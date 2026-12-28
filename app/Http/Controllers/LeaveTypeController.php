<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeaveTypeController extends Controller
{
    public function index(): View
    {
        $jenisCuti = LeaveType::orderBy('id')->paginate(5);

        return view('admin.jenis-cuti.index', compact('jenisCuti'));
    }

    public function create(): View
    {
        return view('admin.jenis-cuti.create');
    }

    public function store(Request $request): RedirectResponse
    {
        LeaveType::create($this->validasi($request));

        return redirect()->route('admin.jenis-cuti.index')->with('sukses', 'Jenis cuti berhasil ditambahkan.');
    }

    public function edit(LeaveType $leaveType): View
    {
        return view('admin.jenis-cuti.edit', compact('leaveType'));
    }

    public function update(Request $request, LeaveType $leaveType): RedirectResponse
    {
        $leaveType->update($this->validasi($request, $leaveType));

        return redirect()->route('admin.jenis-cuti.index')->with('sukses', 'Jenis cuti berhasil diubah.');
    }

    public function destroy(LeaveType $leaveType): RedirectResponse
    {
        if ($leaveType->leaveRequests()->exists()) {
            return back()->with('gagal', 'Jenis cuti sudah dipakai, tidak bisa dihapus.');
        }

        $leaveType->delete();

        return redirect()->route('admin.jenis-cuti.index')->with('sukses', 'Jenis cuti berhasil dihapus.');
    }

    private function validasi(Request $request, ?LeaveType $leaveType = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('leave_types', 'nama')->ignore($leaveType?->id)],
            'kuota_hari' => ['required', 'integer', 'min:1', 'max:365'],
        ]);
    }
}