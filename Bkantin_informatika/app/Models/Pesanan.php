<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'kunci_idempoten',
        'nama_pembeli',
        'catatan',
        'total',
        'user_id',
        'status',
    ];
}
