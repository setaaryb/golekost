<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';
    protected $primaryKey = 'id_ulasan';
    protected $guarded = [];
    const UPDATED_AT = null;
    protected $casts = ['created_at' => 'datetime'];
    public function kos() { return $this->belongsTo(Kos::class, "id_kos"); }
    public function pelanggan() { return $this->belongsTo(User::class, "id_pelanggan"); }
}
