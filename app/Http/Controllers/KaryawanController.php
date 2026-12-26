<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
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
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        return view('admin.karyawan.index', compact('karyawan', 'cari'));
    }
}
