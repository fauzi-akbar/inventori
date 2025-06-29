<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentationController extends Controller
{
    // Menampilkan daftar dokumentasi
    public function index()
    {
        $files = Storage::files('documentation');
        return view('documentation.index', compact('files'));
    }

    // Menampilkan form unggah dokumentasi
    public function create()
    {
        return view('documentation.upload');
    }

    // Menyimpan dokumentasi
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $file = $request->file('file');
        $path = $file->storeAs('documentation', $file->getClientOriginalName());

        return redirect()->route('documentation.index')->with('success', 'Dokumentasi berhasil diunggah.');
    }
}