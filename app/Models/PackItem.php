<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackItem extends Model
{
    protected $table = 'pack_items';

    protected $fillable = ['trip', 'item', 'bag', 'packed'];

    protected $casts = ['packed' => 'boolean'];
}
