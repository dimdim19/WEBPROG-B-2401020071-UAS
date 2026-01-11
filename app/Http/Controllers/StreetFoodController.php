<?php

namespace App\Http\Controllers;
use App\Models\Streetfood;
use Illuminate\Http\Request;


class StreetFoodController extends Controller
{
    // halaman utama (list streetfood)
    public function index(Request $request)
    {
        $lokasi = $request->lokasi;

        $streetfoods = Streetfood::when($lokasi, function ($q) use ($lokasi) {
            $q->where('lokasi', $lokasi);
        })->get();

        return view('streetfood.index', compact('streetfoods', 'lokasi'));
    }

    // detail streetfood
    public function show($id)
    {
        $streetfood = Streetfood::find($id);

        if (!$streetfood) {
            abort(404, 'Tempat streetfood tidak ditemukan');
        }

        return view('streetfood.show', compact('streetfood'));
    }

    // menu streetfood
    public function menu($id)
{
    $streetfood = Streetfood::with('menus')->find($id);

    if (!$streetfood) {
        abort(404);
    }

    return view('streetfood.menu', compact('streetfood'));
}

 public function dashboard()
    {
        $streetfoods = Streetfood::all();
        return view('dashboard.index', compact('streetfoods'));
    }

    public function create()
    {
        $streetfoods = Streetfood::all();
        return view('dashboard.create', compact('streetfoods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'image' => 'required',
            'description' => 'required',
            'no_tlp' => 'nullable|string'
        ]);
        
        Streetfood::create([
            'name' => $request->name,
            'location' => $request->location,
            'image' => $request->image,
            'description' => $request->description,
            'no_tlp' => $request->no_tlp,
        ]);

        return redirect('/dashboard')->with('success', 'Tempat berhasil ditambahkan');
    }

    public function edit($id)
    {
        $streetfood = Streetfood::findOrFail($id);
        return view('dashboard.edit', compact('streetfood'));
    }

    public function update(Request $request, $id)
    {
        $streetfood = Streetfood::findOrFail($id);

        $streetfood->update([
            'name' => $request->name,
            'location' => $request->location,
            'image' => $request->image,
            'description' => $request->description,
            'no_tlp' => $request->no_tlp,
        ]);

        return redirect('/dashboard');
    }

    public function destroy($id)
    {
        $streetfood = Streetfood::findOrFail($id);
        $streetfood->delete();

        return redirect('/dashboard')->with('success', 'Data berhasil dihapus');
    }

    public function byLocation($location)
    {
        $streetfoods = Streetfood::where('location', $location)->get();

        return view('streetfood.location', compact('streetfoods', 'location'));
    }
}
