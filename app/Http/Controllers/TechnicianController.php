<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TechnicianController extends Controller
{
    public function index(Request $request)
    {
        $teknisi = Technician::when($request->cari, function ($query, $cari) {
            $query->where('nama', 'like', "%$cari%")
                ->orWhere('kode', 'like', "%$cari%");
        })->orderBy('id')->get();

        return view('technicians.index', [
            'teknisi' => $teknisi,
            'total' => Technician::count(),
            'aktif' => Technician::where('status', 'Aktif')->count(),
            'network' => Technician::where('keahlian', 'Network')->count(),
            'keahlian' => 4
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|unique:teknisi,kode',
            'nama' => 'required|max:100',
            'departemen' => 'required|max:100',
            'keahlian' => 'required|in:Network,Database,Hardware,Software',
            'telepon' => 'required|max:30',
            'status' => 'required|in:Aktif,Tidak Aktif'
        ]);
        Technician::create($data);
        return back()->with('success', 'Data teknisi berhasil ditambahkan.');
    }

    public function update(Request $request, Technician $technician)
    {
        $data = $request->validate([
            'kode' => ['required', Rule::unique('teknisi')->ignore($technician->id)],
            'nama' => 'required|max:100',
            'departemen' => 'required|max:100',
            'keahlian' => 'required|in:Network,Database,Hardware,Software',
            'telepon' => 'required|max:30',
            'status' => 'required|in:Aktif,Tidak Aktif'
        ]);
        $technician->update($data);
        return back()->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function destroy(Technician $technician)
    {
        $technician->delete();
        return back()->with('success', 'Data teknisi berhasil dihapus.');
    }
}
