<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

/*
|--------------------------------------------------------------------------
| API Routes — Kantin Informatika
|--------------------------------------------------------------------------
|
| Prefix: /api
| GET    /api/menus           -> index   (semua menu)
| POST   /api/menus           -> store   (tambah menu)
| GET    /api/menus/{id}      -> show    (detail menu)
| PUT    /api/menus/{id}      -> update  (edit menu)
| DELETE /api/menus/{id}      -> destroy (hapus menu)
|
*/

Route::apiResource('menus', MenuController::class);
Route::get('pesanan', [PesananController::class, 'index']);
Route::post('pesanan', [PesananController::class, 'store']);

Route::post('/menu/{menu}/foto', function (Request $request, Menu $menu) {
    $request->validate(['foto' => 'required|image|max:2048']);
    $path = $request->file('foto')->store('menu', 'public');
    $menu->update(['foto' => $path]);
    return response()->json([
        'status' => 'sukses',
        'message' => 'Foto tersimpan',
        'data' => ['foto_url' => asset('storage/' . $path)],
    ]);
});

Route::post('/perangkat', function (Request $request) {
    $data = $request->validate([
        'user_id' => 'nullable|integer',
        'token'   => 'required|string',
    ]);
    $userId = $data['user_id'] ?? 1;
    DB::table('perangkats')->updateOrInsert(
        ['user_id' => $userId],
        [
            'token'      => $data['token'],
            'updated_at' => now(),
            'created_at' => now(),
        ]
    );
    return response()->json([
        'status'  => 'sukses',
        'message' => 'Token perangkat tersimpan',
    ]);
});

Route::patch('/pesanan/{id}/status', function (Request $request, int $id) {
    $data = $request->validate([
        'status' => 'required|string',
    ]);

    $userId = 1;
    if (Schema::hasTable('pesanans')) {
        if (Schema::hasColumn('pesanans', 'status')) {
            DB::table('pesanans')->where('id', $id)->update([
                'status'     => $data['status'],
                'updated_at' => now(),
            ]);
        }
        $pesanan = DB::table('pesanans')->where('id', $id)->first();
        $userId = $pesanan->user_id ?? 1;
    }

    if ($data['status'] === 'siap') {
        $perangkat = DB::table('perangkats')->where('user_id', $userId)->first();

        if ($perangkat && $perangkat->token) {
            $messaging = app('firebase.messaging');
            $pesan = CloudMessage::new()
                ->toToken($perangkat->token)
                ->withNotification(Notification::create(
                    'Pesanan siap',
                    "Pesanan #$id siap diambil"
                ))
                ->withData(['id_pesanan' => (string) $id]);
            $messaging->send($pesan);
        }
    }

    return response()->json([
        'status'  => 'sukses',
        'message' => 'Status pesanan diperbarui',
    ]);
});

