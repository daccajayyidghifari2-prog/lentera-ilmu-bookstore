<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class PesanController extends Controller
{
    private array $daftarMenu = ['Nasi Goreng', 'Mie Ayam', 'Es Teh', 'Soto Ayam'];
    public function create()
    {
        return view('pesan', ['daftarMenu' => $this->daftarMenu]);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => ['required', 'string', 'min:3', 'max:50'],
            'email'   => ['required', 'email'],
            'telepon' => ['required', 'numeric', 'digits_between:10,13'],
            'menu'    => ['required', 'in:' . implode(',', $this->daftarMenu)],
            'jumlah'  => ['required', 'integer', 'min:1', 'max:20'],
            'catatan' => ['nullable', 'string', 'max:200'],
            'metode_bayar' => ['required', 'in:tunai,transfer,qris'],
        ], [
            'nama.required' => 'Nama wajib diisi, ya.',
            'nama.min'      => 'Nama minimal :min huruf.',
            'email.email'   => 'Format email belum benar.',
            'jumlah.max'    => 'Maksimal :max porsi per pesanan.',
            
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.numeric' => 'Nomor telepon harus berupa angka.',
            'telepon.digits_between' => 'Nomor telepon harus terdiri dari 10 sampai 13 digit.',
            
            'metode_bayar.required' => 'Metode pembayaran wajib dipilih.',
            'metode_bayar.in' => 'Metode pembayaran tidak valid.',
            ]);
       return redirect()->route('pesan.create')->with('success',
    "Terima kasih, {$validated['nama']}! Pesanan "
    . "{$validated['jumlah']} porsi {$validated['menu']} "
    . "dengan pembayaran "
    . ucfirst($validated['metode_bayar'])
    . " berhasil dicatat."
);
    }
}