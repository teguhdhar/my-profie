<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        // Ambil semua data about dari database
        $abouts = About::all();
        // Kirim data ke view
        return view('admin.abouts.index', compact('abouts'));
    }

    public function create()
    {
        // Tampilkan form tambah data
        return view('admin.abouts.create');
    }

    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        // Simpan data ke database
        About::create($request->all());

        // Redirect ke index dengan pesan sukses
        return redirect()->route('admin.abouts.index')->with('success', 'About berhasil ditambahkan!');
    }

    public function edit(About $about)
    {
        // Kirim data about yang mau diedit ke view
        return view('admin.abouts.edit', compact('about'));
    }

    public function update(Request $request, About $about)
    {
        // Validasi input dari form
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        // Update data di database
        $about->update($request->all());

        return redirect()->route('admin.abouts.index')->with('success', 'About berhasil diupdate!');
    }

    public function destroy(About $about)
    {
        // Hapus data dari database
        $about->delete();

        return redirect()->route('admin.abouts.index')->with('success', 'About berhasil dihapus!');
    }
}
