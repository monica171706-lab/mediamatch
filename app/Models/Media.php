<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'judul',
        'category_id',
        'distributor_id',
        'deskripsi',
        'gambar'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }
}