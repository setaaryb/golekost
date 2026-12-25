<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    protected $guarded = [];
    const UPDATED_AT = null;
    protected $casts = ['created_at' => 'datetime'];
    public function kos() { return $this->belongsTo(Kos::class, "id_kos"); }
    public function pelapor() { return $this->belongsTo(User::class, 'id_pelapor'); }
    public function terlapor() { return $this->belongsTo(User::class, 'id_terlapor'); }
}
