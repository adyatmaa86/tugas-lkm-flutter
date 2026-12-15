<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PesananController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'berhasil',
            'message' => 'Riwayat pesanan berhasil diambil',
            'data' => Pesanan::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $kunci = $request->header('X-Kunci-Idempoten');
        if (!$kunci) {
            return response()->json([
                'message' => 'Header X-Kunci-Idempoten wajib diisi',
            ], 422);
        }

        $sudahAda = Pesanan::where('kunci_idempoten', $kunci)->first();
        if ($sudahAda) {
            return response()->json([
                'data' => $sudahAda,
            ], 200);
        }

        $validated = $request->validate([
            'nama_pembeli' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
            'item' => ['required', 'array', 'min:1'],
            'item.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'item.*.porsi' => ['required', 'integer', 'min:1'],
        ]);

        $total = 0;
        foreach ($validated['item'] as $baris) {
            $menu = Menu::findOrFail($baris['menu_id']);
            if (!$menu->tersedia) {
                return response()->json([
                    'message' => 'Menu sedang tidak tersedia',
                ], 409);
            }
            $total += $menu->harga * $baris['porsi'];
        }

        $atribut = [
            'kunci_idempoten' => $kunci,
            'nama_pembeli' => $validated['nama_pembeli'],
            'catatan' => $validated['catatan'] ?? null,
            'total' => $total,
        ];
        if (Schema::hasColumn('pesanans', 'user_id')) {
            $atribut['user_id'] = 1;
        }
        if (Schema::hasColumn('pesanans', 'status')) {
            $atribut['status'] = 'menunggu';
        }

        $pesanan = Pesanan::create($atribut);

        return response()->json([
            'data' => $pesanan,
        ], 201);
    }
}
