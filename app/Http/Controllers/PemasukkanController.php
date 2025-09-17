<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukkan;

class PemasukkanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input pencarian & limit
        $search = $request->input('search');
        $limit = $request->input('limit', 5); // default 10 kalau ga dipilih

        // Query data pemasukkan
        $query = Pemasukkan::orderBy('tanggal', 'desc');

        if ($search) {
            $query->where('deskripsi', 'like', '%' . $search . '%');
        }

        $data = $query->paginate($limit)->withQueryString();

        return view('pemasukkan', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'deskripsi' => 'required|string',
            'jumlah' => 'required|integer',
        ]);

        Pemasukkan::create($request->all());
        return redirect()->back()->with('success', 'Data pemasukkan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'deskripsi' => 'required|string',
            'jumlah' => 'required|integer',
        ]);

        $pemasukkan = Pemasukkan::findOrFail($id);
        $pemasukkan->update($request->all());

        return redirect()->back()->with('success', 'Data pemasukkan berhasil diupdate!');
    }


    public function destroy($id)
    {
        Pemasukkan::destroy($id);
        return redirect()->back()->with('success', 'Data pemasukkan berhasil dihapus!');
    }
}
