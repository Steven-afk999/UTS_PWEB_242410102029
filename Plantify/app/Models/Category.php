<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'description'
    ];

    // Relasi ke tabel plants
    public function plants()
    {
        return $this->hasMany(Plant::class, 'category_id');
    }
}
