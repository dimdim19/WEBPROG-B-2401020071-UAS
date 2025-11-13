<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StreetFoodController extends Controller
{
    private $streetfoods = [
        [
            'id' => 1,
            'name' => 'Sate Madura Pak Budi',
            'description' => 'Sate ayam khas Madura dengan bumbu kacang kental dan lontong hangat.',
            'image' => 'https://livetoday.id/wp-content/uploads/2024/06/resep-sate-ayam-madura.jpg',
            'location' => 'Jl. Merdeka No.12, Denpasar',
            'no tlp'=> '087856236072'
        ],
        [
            'id' => 2,
            'name' => 'Bakso Malang Cak Man',
            'description' => 'Bakso urat dan bakso halus khas Malang dengan kuah gurih segar.',
            'image' => 'https://awsimages.detik.net.id/community/media/visual/2022/04/04/bakso-malang-17_43.jpeg?w=1200',
            'location' => 'Jl. Diponegoro No.7, Denpasar',
            'no tlp'=> '081856236945'
        ],
        [
            'id' => 3,
            'name' => 'Nasi Goreng Kambing',
            'description' => 'Nasi goreng kambing legendaris dengan rempah kuat dan daging empuk.',
            'image' => 'https://images.tokopedia.net/blog-tokopedia-com/uploads/2021/06/Resep-Nasi-Goreng-Kambing-Spesial.jpg',
            'location' => 'Jl. Gatot Subroto No.45, Denpasar',
            'no tlp'=> '085856236054'
        ],
    ];
    
    public function menu($id)
{
    $streetfoods = [
        1 => [
            'name' => 'Sate Madura Pak Budi',
            'menu' => [
                ['nama' => 'Sate Ayam', 'harga' => 'Rp20.000'],
                ['nama' => 'Sate Campur', 'harga' => 'Rp25.000'],
                ['nama' => 'Lontong', 'harga' => 'Rp5.000']
            ]
        ],
        2 => [
            'name' => 'Bakso Malang Cak Man',
            'menu' => [
                ['nama' => 'Bakso Urat', 'harga' => 'Rp17.000'],
                ['nama' => 'Bakso Halus', 'harga' => 'Rp15.000'],
                ['nama' => 'Pangsit Goreng', 'harga' => 'Rp10.000']
            ]
        ],
        3 => [
            'name' => 'Nasi Goreng Kambing',
            'menu' => [
                ['nama' => 'Nasi Goreng Kambing', 'harga' => 'Rp20.000'],
                ['nama' => 'Nasi Goreng Spesial', 'harga' => 'Rp30.000'],
                ['nama' => 'Gulai Kambing', 'harga' => 'Rp45.000'],
            ]
        ]
    ];

    $streetfood = $streetfoods[$id] ?? null;

    if (!$streetfood) {
        abort(404, 'Menu tidak ditemukan');
    }

    return view('streetfood.menu', compact('streetfood'));
}


    public function index()
    {
        $streetfoods = $this->streetfoods;
        return view('streetfood.index', compact('streetfoods'));
    }

    public function show($id)
    {
        $streetfood = collect($this->streetfoods)->firstWhere('id', $id);

        if (!$streetfood) {
            abort(404, 'Tempat streetfood tidak ditemukan');
        }

        return view('streetfood.show', compact('streetfood'));
    }
}
