<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Penjualan;

class Barang extends Model
{
    protected $table = 'barangs';
    protected $primaryKey = 'kode_barang';
    protected $guarded = [];

    public function penjualans():HasMany{
        return $this->hasMany(Penjualan::class, 'kode_barang');
    }
}
