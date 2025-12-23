<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CafeController extends Controller
{
    public function index()
    {
        $cafes = Cafe::paginate(15);
        return view('admin.cafes.index', compact('cafes'));
    }

    public function create()
    {
        return view('admin.cafes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'rating' => 'required|numeric|min:1|max:5',
            'kategori' => 'required|string|max:100',
            'jam_buka' => 'required|string|max:100',
            'harga' => 'required|string|max:100',
            'fasilitas' => 'nullable|string',
            'deskripsi' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nama);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('cafes', 'public');
        }

        // Convert fasilitas string to array
        if ($request->fasilitas) {
            $data['fasilitas'] = array_map('trim', explode(',', $request->fasilitas));
        }

        Cafe::create($data);

        return redirect()->route('admin.cafes.index')->with('success', 'Cafe berhasil ditambahkan');
    }

    public function show(Cafe $cafe)
    {
        return view('admin.cafes.show', compact('cafe'));
    }

    public function edit(Cafe $cafe)
    {
        return view('admin.cafes.edit', compact('cafe'));
    }

    public function update(Request $request, Cafe $cafe)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'rating' => 'required|numeric|min:1|max:5',
            'kategori' => 'required|string|max:100',
            'jam_buka' => 'required|string|max:100',
            'harga' => 'required|string|max:100',
            'fasilitas' => 'nullable|string',
            'deskripsi' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nama);

        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail
            if ($cafe->thumbnail) {
                Storage::disk('public')->delete($cafe->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('cafes', 'public');
        }

        // Convert fasilitas string to array
        if ($request->fasilitas) {
            $data['fasilitas'] = array_map('trim', explode(',', $request->fasilitas));
        }

        $cafe->update($data);

        return redirect()->route('admin.cafes.index')->with('success', 'Cafe berhasil diupdate');
    }

    public function destroy(Cafe $cafe)
    {
        // Delete thumbnail
        if ($cafe->thumbnail) {
            Storage::disk('public')->delete($cafe->thumbnail);
        }

        $cafe->delete();

        return redirect()->route('admin.cafes.index')->with('success', 'Cafe berhasil dihapus');
    }
}
