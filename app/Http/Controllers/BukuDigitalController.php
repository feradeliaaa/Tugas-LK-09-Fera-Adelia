<?php

namespace App\Http\Controllers;

use App\Models\BukuDigital;
use Illuminate\Http\Request;

class BukuDigitalController extends Controller
{
    public function index()
    {
        $buku = BukuDigital::all();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
           $request->validate([
        'judul_buku' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'kategori' => 'required',
        'cover_buku' => 'image|mimes:jpg,jpeg,png|max:2048'
    ]);
      $data = $request->all();

    if ($request->hasFile('cover_buku')) {
        $file = $request->file('cover_buku');
        $filename = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('covers'), $filename);
        $data['cover_buku'] = $filename;
    }


         BukuDigital::create($data);

        return redirect('/buku');
    }

    public function edit(BukuDigital $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, BukuDigital $buku)
    {
     
    $data = $request->all();

    if ($request->hasFile('cover_buku')) {
        $file = $request->file('cover_buku');
        $filename = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('covers'), $filename);
        $data['cover_buku'] = $filename;
    }

    $buku->update($data);
        return redirect('/buku');
    }

    public function destroy(BukuDigital $buku)
    {
        $buku->delete();

        return redirect('/buku');
    }
}