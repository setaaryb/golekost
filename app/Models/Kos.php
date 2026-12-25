<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    protected $table = 'kos';
    protected $primaryKey = 'id_kos';
    protected $guarded = [];
    protected $casts = ["id_owner" => "integer"];

    public function owner() { return $this->belongsTo(User::class, "id_owner"); }
    public function ulasan() { return $this->hasMany(Ulasan::class, "id_kos"); }
    public function transaksi() { return $this->hasMany(Transaksi::class, "id_kos"); }

    public function scopeAktif($q) { return $q->where("status_listing", "aktif"); }
    public function scopeDenganRating($q) { return $q->withAvg(["ulasan as rating_rata" => fn ($u) => $u->where("status_ulasan", "tampil")], "rating"); }
}
