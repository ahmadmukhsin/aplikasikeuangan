<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input pencarian & limit
        $search = $request->input('search');
        $limit = $request->input('limit', 5); // default 10 kalau ga dipilih

        // Query data pemasukkan
        $query = Pengeluaran::orderBy('tanggal', 'desc');

        if ($search) {
            $query->where('deskripsi', 'like', '%' . $search . '%');
        }

        $data = $query->paginate($limit)->withQueryString();

        return view('pengeluaran', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'deskripsi' => 'required|string',
            'jumlah' => 'required|integer',
        ]);

        Pengeluaran::create($request->all());
        return redirect()->back()->with('success', 'Data pengeluaran berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'deskripsi' => 'required|string',
            'jumlah' => 'required|integer',
        ]);

        $pengeluaran = Pengeluaran::findOrFail($id);
        $pengeluaran->update($request->all());
        return redirect()->back()->with('success', 'Data pengeluaran berhasil diupdate!');
    }

    public function destroy($id)
    {
        Pengeluaran::destroy($id);
        return redirect()->back()->with('success', 'Data pengeluaran berhasil dihapus!');
    }
}
