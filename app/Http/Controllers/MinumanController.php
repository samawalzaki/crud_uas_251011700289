<?php

namespace App\Http\Controllers;

use App\Models\Minuman;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MinumanController extends Controller
{
    public function publicIndex()
    {
        $minumans = Minuman::all();
        return view('koleksi', compact('minumans'));
    }

    public function index()
    {
        $minumans = Minuman::all();
        return view('minuman.index', compact('minumans'));
    }

    public function create()
    {
        return view('minuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_minuman' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'ukuran' => 'required|string|max:100',
        ]);

        $namaGambar = $request->file('gambar')->hashName();

        $request->file('gambar')->move(public_path('uploads/minuman'), $namaGambar);

        Minuman::create([
            'gambar' => 'uploads/minuman/' . $namaGambar,
            'nama_minuman' => $request->nama_minuman,
            'jenis' => $request->jenis,
            'harga' => $request->harga,
            'ukuran' => $request->ukuran,
        ]);

        return redirect()->route('minuman.index')
            ->with('success', 'Data minuman berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $minuman = Minuman::findOrFail($id);
        return view('minuman.edit', compact('minuman'));
    }

    public function update(Request $request, string $id)
    {
        $minuman = Minuman::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_minuman' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'ukuran' => 'required|string|max:100',
        ]);

        $data = $request->only([
            'nama_minuman',
            'jenis',
            'harga',
            'ukuran',
        ]);

        if ($request->hasFile('gambar')) {
            $namaGambar = $request->file('gambar')->hashName();

            $request->file('gambar')->move(public_path('uploads/minuman'), $namaGambar);

            $data['gambar'] = 'uploads/minuman/' . $namaGambar;
        }

        $minuman->update($data);

        return redirect()->route('minuman.index')
            ->with('success', 'Data minuman berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $minuman = Minuman::findOrFail($id);
        $minuman->delete();

        return redirect()->route('minuman.index')
            ->with('success', 'Data minuman berhasil dihapus.');
    }

    public function exportPdf()
    {
        $minumans = Minuman::all();
        $pdf = Pdf::loadView('minuman.pdf', compact('minumans'));

        return $pdf->download('laporan-data-minuman.pdf');
    }
}
