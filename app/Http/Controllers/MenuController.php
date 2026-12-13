<?php

namespace App\Http\Controllers;

class MenuController extends Controller
{
    // Data katalog buku
    public function dataMenu(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Laskar Pelangi',
                'harga' => 85000,
                'kategori' => 'Novel',
                'tersedia' => true,
                'deskripsi' => 'Novel karya Andrea Hirata tentang perjuangan dan pendidikan.'
            ],
            [
                'id' => 2,
                'nama' => 'Bumi',
                'harga' => 95000,
                'kategori' => 'Novel',
                'tersedia' => true,
                'deskripsi' => 'Novel fantasi karya Tere Liye.'
            ],
            [
                'id' => 3,
                'nama' => 'Atomic Habits',
                'harga' => 110000,
                'kategori' => 'Pengembangan Diri',
                'tersedia' => true,
                'deskripsi' => 'Buku tentang membangun kebiasaan positif.'
            ],
            [
                'id' => 4,
                'nama' => 'Filosofi Teras',
                'harga' => 89000,
                'kategori' => 'Filsafat',
                'tersedia' => false,
                'deskripsi' => 'Buku pengantar filsafat Stoisisme.'
            ],
            [
                'id' => 5,
                'nama' => 'Pemrograman PHP',
                'harga' => 75000,
                'kategori' => 'Teknologi',
                'tersedia' => true,
                'deskripsi' => 'Buku pembelajaran dasar pemrograman PHP.'
            ],
            [
                'id' => 6,
                'nama' => 'Basis Data',
                'harga' => 80000,
                'kategori' => 'Pendidikan',
                'tersedia' => true,
                'deskripsi' => 'Buku pembelajaran konsep dan pengelolaan basis data.'
            ],
        ];
    }

    // Menampilkan seluruh katalog buku
    public function index()
    {
        return view('menu.index', [
            'daftarMenu' => $this->dataMenu()
        ]);
    }

    // Menampilkan detail buku berdasarkan ID
    public function show(int $id)
    {
        $menu = collect($this->dataMenu())
            ->firstWhere('id', $id);

        abort_if(!$menu, 404);

        return view('menu.show', [
            'menu' => $menu
        ]);
    }
}