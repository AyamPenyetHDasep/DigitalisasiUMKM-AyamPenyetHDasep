<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index()
    {
        $menus = Menu::where('is_active', true)->get();
        $transaksi = Transaksi::latest()->get();

        return view('transaksi', compact('menus', 'transaksi'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*' => 'required|integer|min:0',
            'jumlah' => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:Tunai,QRIS',
        ]);

        $items = collect($request->items)
            ->filter(fn ($jumlah) => $jumlah > 0);

        if ($items->isEmpty()) {
            return back()->withErrors([
                'items' => 'Pilih minimal satu menu.'
            ])->withInput();
        }

        $porsi = (int) $request->input('jumlah', 1);

        DB::transaction(function () use ($items, $request, $porsi) {
            $kodePesanan = 'ORD-' . strtoupper(Str::random(8));

            foreach ($items as $menuId => $jumlahItem) {
                $menu = Menu::findOrFail($menuId);
                $jumlahAkhir = (int) $jumlahItem * $porsi;

                Transaksi::create([
                    'kode_pesanan' => $kodePesanan,
                    'nama_menu' => $menu->nama_menu,
                    'jumlah' => $jumlahAkhir,
                    'harga_satuan' => $menu->harga,
                    'total_harga' => $menu->harga * $jumlahAkhir,
                    'tanggal_transaksi' => now()->toDateString(),
                    'waktu_transaksi' => now(),
                    'metode_pembayaran' => $request->metode_pembayaran,
                ]);
            }
        });

        return redirect('/transaksi')
            ->with('sukses', 'Transaksi berhasil disimpan!');
    }
}
