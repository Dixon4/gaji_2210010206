<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JabatanKaryawan;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Alert;

class JabatanKaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jabatanKaryawan = JabatanKaryawan::with(['jabatan', 'karyawan'])
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('jabatan_karyawan.index', compact('jabatanKaryawan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        $karyawans = Karyawan::orderBy('nama_lengkap')->get();

        return view('jabatan_karyawan.tambah', compact('jabatans', 'karyawans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'jabatan_id'    => 'required|exists:jabatan,id',
            'karyawan_id'   => 'required|exists:karyawan,id',
            'tanggal_mulai' => 'required|date',
        ]);

        JabatanKaryawan::create([
            'jabatan_id'    => $request->jabatan_id,
            'karyawan_id'   => $request->karyawan_id,
            'tanggal_mulai' => $request->tanggal_mulai,
        ]);

        Alert::success('Sukses', 'Berhasil Menambahkan Jabatan Karyawan');
        return redirect()->route('jabatan-karyawan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JabatanKaryawan $jabatan_karyawan)
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        $karyawans = Karyawan::orderBy('nama_lengkap')->get();

        return view('jabatan_karyawan.edit', [
            'jabatanKaryawan' => $jabatan_karyawan,
            'jabatans'        => $jabatans,
            'karyawans'       => $karyawans,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JabatanKaryawan $jabatan_karyawan)
    {
        $this->validate($request, [
            'jabatan_id'    => 'required|exists:jabatan,id',
            'karyawan_id'   => 'required|exists:karyawan,id',
            'tanggal_mulai' => 'required|date',
        ]);

        $jabatan_karyawan->update([
            'jabatan_id'    => $request->jabatan_id,
            'karyawan_id'   => $request->karyawan_id,
            'tanggal_mulai' => $request->tanggal_mulai,
        ]);

        Alert::success('Sukses', 'Berhasil Mengupdate Jabatan Karyawan');
        return redirect()->route('jabatan-karyawan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JabatanKaryawan $jabatan_karyawan)
    {
        $jabatan_karyawan->delete();

        Alert::success('Sukses', 'Berhasil Menghapus Jabatan Karyawan');
        return redirect()->route('jabatan-karyawan.index');
    }
}

