<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $guarded = [];
    const UPDATED_AT = null;
    protected $casts = ['tanggal_mulai' => 'date', 'created_at' => 'datetime', 'id_pelanggan' => 'integer'];
    public function kos() { return $this->belongsTo(Kos::class, "id_kos"); }
    public function pelanggan() { return $this->belongsTo(User::class, "id_pelanggan"); }
}
