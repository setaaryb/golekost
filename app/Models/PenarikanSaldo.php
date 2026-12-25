<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenarikanSaldo extends Model
{
    protected $table = 'penarikan_saldo';
    protected $primaryKey = 'id_penarikan';
    protected $guarded = [];
    const UPDATED_AT = null;
    protected $casts = ['created_at' => 'datetime', 'id_owner' => 'integer'];
}
