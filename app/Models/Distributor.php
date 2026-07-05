<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $fillable = [
        'nama_distributor',
        'alamat',
        'no_hp'
    ];

    public function media()
    {
        return $this->hasMany(Media::class);
    }
}