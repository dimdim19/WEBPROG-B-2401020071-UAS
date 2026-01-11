<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Streetfood;

class MenuController extends Controller
{
    public function create($streetfood_id)
    {
        $streetfood = Streetfood::findOrFail($streetfood_id);
        return view('menu.create', compact('streetfood'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'streetfood_id' => 'required',
            'nama' => 'required',
            'harga' => 'required',
            'image' => 'nullable'
        ]);

        Menu::create([
            'streetfood_id' => $request->streetfood_id,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'image' => $request->image,
        ]);

        return redirect('/dashboard')->with('success', 'Menu berhasil ditambahkan');
    }
}
