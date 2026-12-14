<?php

namespace App\Http\Controllers;

class MenuController extends Controller
{
    private function dataMenu(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Nasi Goreng',
                'harga' => 15000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'gambar' => 'images/menu/nasi-goreng.jpg',
                'deskripsi' => 'Pedas gurih, telur mata sapi.',
            ],
            [
                'id' => 2,
                'nama' => 'Mie Ayam',
                'harga' => 13000,
                'kategori' => 'Makanan',
                'tersedia' => false,
                'gambar' => 'images/menu/mie-ayam.jpg',
                'deskripsi' => 'Kuah kaldu hangat, bakso kenyal.',
            ],
            [
                'id' => 3,
                'nama' => 'Soto Ayam',
                'harga' => 14000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'gambar' => 'images/menu/soto-ayam.jpg',
                'deskripsi' => 'Kuah kuning segar, suwiran ayam.',
            ],
            [
                'id' => 4,
                'nama' => 'Es Teh',
                'harga' => 4000,
                'kategori' => 'Minuman',
                'tersedia' => true,
                'gambar' => 'images/menu/es-teh.jpg',
                'deskripsi' => 'Segar, manisnya pas.',
            ],
        ];
    }

    public function index()
    {
        return view('menu.index', [
            'daftarMenu' => $this->dataMenu(),
        ]);
    }

    public function show(int $id)
    {
        $menu = collect($this->dataMenu())->firstWhere('id', $id);
        abort_if(! $menu, 404);

        return view('menu.show', compact('menu'));
    }
}