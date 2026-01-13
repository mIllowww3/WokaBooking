<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    // Tampilkan semua kelas
    public function index()
    {
        $classes = ClassModel::all();
        return view('admin.classes.index', compact('classes'));
    }

    // Form tambah kelas
    public function create()
    {
        return view('admin.classes.create');
    }

    // Simpan kelas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas'       => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'level'            => 'nullable|string',
            'durasi'           => 'nullable|integer|min:1',   // jam per hari
            'durasi_bulanan'   => 'nullable|integer|min:1',   // masa aktif paket (bulan)
        ]);

        ClassModel::create($validated);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    // Tampilkan detail kelas
    public function show(ClassModel $class)
    {
        return view('admin.classes.show', compact('class'));
    }

    // Form edit kelas
    public function edit(ClassModel $class)
    {
        return view('admin.classes.edit', compact('class'));
    }

    // Update kelas
    public function update(Request $request, ClassModel $class)
    {
        $validated = $request->validate([
            'nama_kelas'       => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'level'            => 'nullable|string',
            'durasi'           => 'nullable|integer|min:1',
            'durasi_bulanan'   => 'nullable|integer|min:1',
        ]);

        $class->update($validated);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    // Hapus kelas
    public function destroy(ClassModel $class)
    {
        $class->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
