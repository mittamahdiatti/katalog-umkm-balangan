<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'image', 'image2', 'category'];

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

}
