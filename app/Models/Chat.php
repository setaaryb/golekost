<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $table = 'chat';
    protected $primaryKey = 'id_chat';
    protected $guarded = [];
    const UPDATED_AT = null;
    protected $casts = ['created_at' => 'datetime', 'is_read' => 'boolean', 'id_pengirim' => 'integer', 'id_penerima' => 'integer', 'id_kos' => 'integer'];
    public function kos() { return $this->belongsTo(Kos::class, "id_kos"); }
}
