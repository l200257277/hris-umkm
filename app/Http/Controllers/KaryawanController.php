<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->query('cari');

        $karyawan = User::query()
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('name', 'like', "%{$cari}%")
                      ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.karyawan.index', compact('karyawan', 'cari'));
    }

    public function create(): View
    {
        return view('admin.karyawan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jabatan' => ['required', 'string', 'max:100'],
            'tanggal_masuk' => ['required', 'date', 'before_or_equal:today'],
            'role' => ['required', 'in:admin,karyawan'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create($data);

        return redirect()->route('admin.karyawan.index')
            ->with('sukses', 'Karyawan berhasil ditambahkan.');
    }    

    public function edit(User $karyawan): View
    {
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, User $karyawan): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($karyawan->id)],
            'jabatan' => ['required', 'string', 'max:100'],
            'tanggal_masuk' => ['required', 'date', 'before_or_equal:today'],
            'role' => ['required', 'in:admin,karyawan'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ($karyawan->is($request->user()) && $data['role'] !== $karyawan->role) {
            return back()->withErrors(['role' => 'Anda tidak bisa mengubah peran akun sendiri.'])->withInput();
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $karyawan->update($data);

        return redirect()->route('admin.karyawan.index')
            ->with('sukses', 'Data karyawan berhasil diubah.');
    }    
    
    public function destroy(Request $request, User $karyawan): RedirectResponse
    {
        // admin tidak boleh menghapus akunnya sendiri
        if ($karyawan->is($request->user())) {
            return back()->with('gagal', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $karyawan->delete();

        return redirect()->route('admin.karyawan.index')
            ->with('sukses', 'Karyawan berhasil dihapus.');
    }   
}
