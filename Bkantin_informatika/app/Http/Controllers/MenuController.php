<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Menus', description: 'Operasi CRUD Menu Kantin Informatika')]
class MenuController extends Controller
{
    #[OA\Get(
        path: '/api/menus',
        operationId: 'getMenuList',
        tags: ['Menus'],
        summary: 'Dapatkan daftar semua menu',
        description: 'Mengembalikan semua menu kantin dengan opsi filter kategori'
    )]
    #[OA\Parameter(
        name: 'kategori',
        description: 'Filter kategori menu (makanan / minuman / semua)',
        in: 'query',
        required: false,
        schema: new OA\Schema(type: 'string', enum: ['semua', 'makanan', 'minuman'])
    )]
    #[OA\Response(
        response: 200,
        description: 'Berhasil mengambil daftar menu'
    )]
    public function index(Request $request)
    {
        $query = Menu::query();

        if ($request->has('kategori') && $request->kategori !== 'semua') {
            $query->where('kategori', $request->kategori);
        }

        $menus = $query->latest()->get();

        return response()->json([
            'status' => 'sukses',
            'data'   => $menus,
        ]);
    }

    #[OA\Post(
        path: '/api/menus',
        operationId: 'storeMenu',
        tags: ['Menus'],
        summary: 'Tambah menu baru',
        description: 'Menyimpan menu baru ke database'
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['nama', 'harga', 'kategori'],
            properties: [
                new OA\Property(property: 'nama', type: 'string', example: 'Nasi Goreng Spesial'),
                new OA\Property(property: 'harga', type: 'integer', example: 15000),
                new OA\Property(property: 'kategori', type: 'string', enum: ['makanan', 'minuman'], example: 'makanan'),
                new OA\Property(property: 'tersedia', type: 'boolean', example: true),
                new OA\Property(property: 'catatan', type: 'string', nullable: true, example: 'Pedas manis')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Menu berhasil ditambahkan')]
    #[OA\Response(response: 422, description: 'Validasi gagal')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'harga'    => 'required|integer|min:0',
            'kategori' => 'required|in:makanan,minuman',
            'tersedia' => 'boolean',
            'catatan'  => 'nullable|string|max:255',
        ]);

        $menu = Menu::create($validated);

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Menu berhasil ditambahkan.',
            'data'    => $menu,
        ], 201);
    }

    #[OA\Get(
        path: '/api/menus/{id}',
        operationId: 'getMenuById',
        tags: ['Menus'],
        summary: 'Dapatkan detail satu menu',
        description: 'Mengembalikan data satu menu berdasarkan ID'
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'ID Menu',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Berhasil mengambil detail menu')]
    #[OA\Response(response: 404, description: 'Menu tidak ditemukan')]
    public function show(string $id)
    {
        $menu = Menu::findOrFail($id);

        return response()->json([
            'status' => 'sukses',
            'data'   => $menu,
        ]);
    }

    #[OA\Put(
        path: '/api/menus/{id}',
        operationId: 'updateMenu',
        tags: ['Menus'],
        summary: 'Perbarui data menu',
        description: 'Mengupdate menu yang ada berdasarkan ID'
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'ID Menu yang akan diperbarui',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'nama', type: 'string', example: 'Es Teh Manis Jumbo'),
                new OA\Property(property: 'harga', type: 'integer', example: 5000),
                new OA\Property(property: 'kategori', type: 'string', enum: ['makanan', 'minuman'], example: 'minuman'),
                new OA\Property(property: 'tersedia', type: 'boolean', example: true),
                new OA\Property(property: 'catatan', type: 'string', nullable: true, example: 'Gula sedikit')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Menu berhasil diperbarui')]
    #[OA\Response(response: 404, description: 'Menu tidak ditemukan')]
    public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'nama'     => 'sometimes|required|string|max:255',
            'harga'    => 'sometimes|required|integer|min:0',
            'kategori' => 'sometimes|required|in:makanan,minuman',
            'tersedia' => 'sometimes|boolean',
            'catatan'  => 'nullable|string|max:255',
        ]);

        $menu->update($validated);

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Menu berhasil diperbarui.',
            'data'    => $menu,
        ]);
    }

    #[OA\Delete(
        path: '/api/menus/{id}',
        operationId: 'deleteMenu',
        tags: ['Menus'],
        summary: 'Hapus menu',
        description: 'Menghapus menu berdasarkan ID'
    )]
    #[OA\Parameter(
        name: 'id',
        description: 'ID Menu yang akan dihapus',
        in: 'path',
        required: true,
        schema: new OA\Schema(type: 'integer')
    )]
    #[OA\Response(response: 200, description: 'Menu berhasil dihapus')]
    #[OA\Response(response: 404, description: 'Menu tidak ditemukan')]
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return response()->json([
            'status'  => 'sukses',
            'message' => 'Menu berhasil dihapus.',
        ]);
    }
}

