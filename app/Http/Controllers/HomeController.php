<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $cafes = \App\Models\Cafe::all();
        $kotas = \App\Models\Cafe::distinct('city')->pluck('city')->filter();
        $kategoris = \App\Models\Cafe::distinct('kategori')->pluck('kategori')->filter();
        $mapCafes = \App\Models\Cafe::select('name', 'latitude', 'longitude', 'address')->get();

        return view('home', compact('cafes', 'kotas', 'kategoris', 'mapCafes'));
    }
}