<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //Questa proprieta definisce i campi del mio modello
    protected $fillable = [
        'name',
        'description',
        'price',
    ];
}
