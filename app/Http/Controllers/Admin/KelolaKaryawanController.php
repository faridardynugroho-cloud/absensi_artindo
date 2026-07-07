<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KelolaKaryawanController extends Controller
{
    protected string $defaultPassword = 'password123';

    /**
     * Tampilkan daftar karyawan & admin (dengan search & filter).
     */
    public function index(Request $request)
    {
        // Tampilkan semua user (karyawan + admin) di halaman kelola ini.
        // Kalau mau tetap khusus karyawan saja, tinggal tambahkan lagi
        // ->where('role', 'karyawan')
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nohp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jabatan')) {
            $query->where('jabatan', $request->jabatan);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $karyawanList = $query->latest()->paginate(10)->withQueryString();

        return view('admin.kelola_karyawan.index', compact('karyawanList'));
    }

    public function create()
    {
        return view('admin.kelola_karyawan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'nohp'     => ['required', 'string', 'max:20'],
            'jabatan'  => ['required', 'string', 'max:100'],
            'status'   => ['required', Rule::in(['aktif', 'nonaktif'])],
            'role'     => ['required', Rule::in(['karyawan', 'admin'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('admin.kelola_karyawan.index')
            ->with('success', 'User baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $karyawan = User::findOrFail($id);

        return view('admin.kelola_karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = User::findOrFail($id);

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($karyawan->id)],
            'nohp'    => ['required', 'string', 'max:20'],
            'jabatan' => ['required', 'string', 'max:100'],
            'status'  => ['required', Rule::in(['aktif', 'nonaktif'])],
            'role'    => ['required', Rule::in(['karyawan', 'admin'])],
        ]);

        $karyawan->update($validated);

        return redirect()
            ->route('admin.kelola_karyawan.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $karyawan = User::findOrFail($id);
        $karyawan->delete();

        return redirect()
            ->route('admin.kelola_karyawan.index')
            ->with('success', 'User berhasil dihapus.');
    }

    public function resetPassword($id)
    {
        $karyawan = User::findOrFail($id);

        $karyawan->update([
            'password' => Hash::make($this->defaultPassword),
            'reset_password' => false, 
        ]);

        return redirect()
            ->route('admin.kelola_karyawan.index')
            ->with('success', "Password {$karyawan->name} berhasil direset ke default ({$this->defaultPassword}).");
    }
}
