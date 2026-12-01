<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $menus = Menu::where('tersedia', true)
            ->get()
            ->map(fn ($menu) => [
                'id' => $menu->id,
                'nama' => $menu->nama,
                'kategori' => $menu->kategori,
                'harga' => $menu->harga,
                'gambar' => $menu->gambar,
            ]);

        return view('kasir.home', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => [
                'required',
                'string', // ID STRING: sebelumnya 'integer'
                'distinct',
                'exists:menus,id',
            ],
            'items.*.qty' => [
                'required',
                'integer',
                'min:1',
            ],
            'metode_pembayaran' => ['required', 'in:tunai,qris'],
            // Wajib hanya untuk tunai. Untuk QRIS diabaikan, server yang menetapkan.
            'uang_diterima' => ['required_if:metode_pembayaran,tunai', 'nullable', 'integer', 'min:0'],
        ]);

        $transaksi = DB::transaction(function () use ($validated) {
            $menuIds = collect($validated['items'])
                ->pluck('menu_id')
                ->all();

            // Ambil harga dari database, bukan dari browser.
            $menus = Menu::whereIn('id', $menuIds)
                ->where('tersedia', true)
                ->get()
                ->keyBy('id');

            if ($menus->count() !== count($menuIds)) {
                abort(422, 'Ada menu yang sudah tidak tersedia.');
            }

            $itemsData = [];
            $total = 0;

            foreach ($validated['items'] as $item) {
                $menu = $menus->get($item['menu_id']);
                $subtotal = (int) $menu->harga * $item['qty'];

                $total += $subtotal;

                $itemsData[] = [
                    'menu_id' => $menu->id,
                    'harga_satuan' => $menu->harga,
                    'qty' => $item['qty'],
                    'subtotal' => $subtotal,
                ];
            }

            $metode = $validated['metode_pembayaran'];

            if ($metode === 'qris') {
                // QRIS: nominal = total, kembalian 0.
                $dibayar = $total;
            } else {
                $dibayar = (int) $validated['uang_diterima'];

                if ($dibayar < $total) {
                    abort(422, 'Uang diterima kurang dari total transaksi.');
                }
            }

            $transaksi = Transaksi::create([
                'kasir_id' => Auth::id(),
                'metode_pembayaran' => $metode,
                'total' => $total,
                'uang_diterima' => $dibayar,
                'kembalian' => $dibayar - $total,
            ]);

            $transaksi->items()->createMany($itemsData);

            return $transaksi;
        });

        return response()->json([
            'message' => 'Transaksi berhasil disimpan.',
            'transaksi_id' => $transaksi->id,
            'total' => $transaksi->total,
            'kembalian' => $transaksi->kembalian,
            'struk_url' => route(
                'kasir.transaksi.struk',
                $transaksi->id
            ),
        ]);
    }

    public function struk(Transaksi $transaksi)
    {
        // ID STRING: sebelumnya (int) === (int), yang membuat semua id 'USxx' dianggap 0
        abort_unless(
            (string) $transaksi->kasir_id === (string) Auth::id(),
            403
        );

        $transaksi->load('items.menu', 'kasir');

        return view('kasir.struk', compact('transaksi'));
    }
}