<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Category;
use App\Models\Distributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // ✅ Halaman Beranda / Dashboard User
    public function beranda()
    {
        $media = Media::with(['category', 'distributor'])->latest()->get();
        return view('user.dashboard', compact('media'));
    }

    // ✅ TAMBAHAN: Halaman Detail Media untuk Pengguna
    public function show(string $id)
    {
        $media = Media::with(['category', 'distributor'])->findOrFail($id);
        return view('user.media.detail', compact('media'));
    }

    // ✅ Daftar Media Admin
    public function index()
    {
        $media = Media::with('category','distributor')->get();
        return view('admin.media.index', compact('media'));
    }

    // ✅ Tambah Media
    public function create()
    {
        $categories = Category::all();
        $distributors = Distributor::all();
        return view('admin.media.create', compact('categories','distributors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'=>'required',
            'category_id'=>'required',
            'distributor_id'=>'required',
            'deskripsi'=>'required',
            'gambar'=>'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambar = null;
        if($request->hasFile('gambar')){
            $gambar = $request->file('gambar')->store('media','public');
        }

        Media::create([
            'judul'=>$request->judul,
            'category_id'=>$request->category_id,
            'distributor_id'=>$request->distributor_id,
            'deskripsi'=>$request->deskripsi,
            'gambar'=>$gambar
        ]);

        return redirect()->route('admin.media.index')
            ->with('success','Media berhasil ditambahkan');
    }

    // ✅ Ubah Media
    public function edit(Media $medium)
    {
        $categories = Category::all();
        $distributors = Distributor::all();
        return view('admin.media.edit',[
            'media'=>$medium,
            'categories'=>$categories,
            'distributors'=>$distributors
        ]);
    }

    public function update(Request $request, Media $medium)
    {
        $request->validate([
            'judul'=>'required',
            'category_id'=>'required',
            'distributor_id'=>'required',
            'deskripsi'=>'required',
            'gambar'=>'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if($request->hasFile('gambar')){
            if($medium->gambar){
                Storage::disk('public')->delete($medium->gambar);
            }
            $medium->gambar = $request->file('gambar')->store('media','public');
        }

        $medium->judul = $request->judul;
        $medium->category_id = $request->category_id;
        $medium->distributor_id = $request->distributor_id;
        $medium->deskripsi = $request->deskripsi;
        $medium->save();

        return redirect()->route('admin.media.index')
            ->with('success','Media berhasil diperbarui');
    }

    // ✅ Hapus Media
    public function destroy(Media $medium)
    {
        if($medium->gambar){
            Storage::disk('public')->delete($medium->gambar);
        }
        $medium->delete();

        return redirect()->route('admin.media.index')
            ->with('success','Media berhasil dihapus');
    }
}