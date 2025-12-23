<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $kota = $request->get('kota');
        $kategori = $request->get('kategori');
        $rating = $request->get('rating');

        $cafes = Cafe::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('address', 'like', '%' . $search . '%');
            })
            ->when($kota, function ($query) use ($kota) {
                $query->where('city', $kota);
            })
            ->when($kategori, function ($query) use ($kategori) {
                $query->where('kategori', $kategori);
            })
            ->when($rating, function ($query) use ($rating) {
                $query->where('rating', '>=', $rating);
            })
            ->orderBy('rating', 'desc')
            ->paginate(12);

        $kotas = Cafe::distinct('city')->pluck('city');
        $kategoris = Cafe::distinct('kategori')->pluck('kategori');

        return view('cafe.index', compact('cafes', 'kotas', 'kategoris', 'search', 'kota', 'kategori', 'rating'));
    }

    public function show(Cafe $cafe)
    {
        return view('cafe.show', compact('cafe'));
    }
}