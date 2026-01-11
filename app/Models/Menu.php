<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Streetfood;

class Menu extends Model
{
    protected $fillable = [
    'streetfood_id', 'nama', 'harga', 'image'
];

    public function streetfood()
    {
        return $this->belongsTo(Streetfood::class);
    }
}

