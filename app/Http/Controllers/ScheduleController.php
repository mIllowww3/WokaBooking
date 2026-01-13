<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    // Tampilkan semua jadwal
    public function index()
    {
        $schedules = Schedule::with('classModel')
            ->latest()
            ->get();

        return view('admin.schedules.index', compact('schedules'));
    }

    // Form tambah jadwal
    public function create()
    {
        $classes = ClassModel::all();
        return view('admin.schedules.create', compact('classes'));
    }

    // Simpan jadwal baru
    public function store(Request $request)
    {
        $request->validate([
            'class_model_id' => 'required|exists:class_models,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'kuota' => 'required|integer|min:1',
        ]);

        // Ambil kelas
        $class = ClassModel::findOrFail($request->class_model_id);

        // Hitung jam selesai otomatis (berdasarkan durasi kelas)
        $jamMulai = Carbon::createFromFormat('H:i', $request->jam_mulai);
        $jamSelesai = $jamMulai->copy()->addHours($class->durasi);

        Schedule::create([
            'class_model_id' => $class->id,
            'hari' => $request->hari,
            'jam_mulai' => $jamMulai->format('H:i'),
            'jam_selesai' => $jamSelesai->format('H:i'),
            'kuota' => $request->kuota,
            'status' => 'aktif',
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan');
    }

    // Form edit jadwal
    public function edit(Schedule $schedule)
    {
        $classes = ClassModel::all();
        return view('admin.schedules.edit', compact('schedule', 'classes'));
    }

    // Update jadwal
    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'class_model_id' => 'required|exists:class_models,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'kuota' => 'required|integer|min:1',
        ]);

        $class = ClassModel::findOrFail($request->class_model_id);

        $jamMulai = Carbon::createFromFormat('H:i', $request->jam_mulai);
        $jamSelesai = $jamMulai->copy()->addHours($class->durasi);

        $schedule->update([
            'class_model_id' => $class->id,
            'hari' => $request->hari,
            'jam_mulai' => $jamMulai->format('H:i'),
            'jam_selesai' => $jamSelesai->format('H:i'),
            'kuota' => $request->kuota,
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui');
    }

    // Hapus jadwal
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus');
    }
}
