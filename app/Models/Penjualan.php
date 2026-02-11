<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    protected $table = 'penjualans';

    protected $primaryKey = 'faktur';

    protected $guarded = [];



    public function pelanggan():BelongsTo{
        return $this->belongsTo(Pelanggan::class, 'no_pelanggan');
    }
}
