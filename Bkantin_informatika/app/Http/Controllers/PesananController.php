<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function store(Request $request)
    {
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

        return response()->json([
            'data' => [
                'id' => time(),
                'nama_pembeli' => $validated['nama_pembeli'],
                'catatan' => $validated['catatan'] ?? null,
                'total' => $total,
            ],
        ], 201);
    }
}
