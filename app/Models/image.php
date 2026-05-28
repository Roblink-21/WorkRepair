<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class image extends Model
{
    /** @use HasFactory<\Database\Factories\ImageFactory> */
    use HasFactory;

     // Relación polimórfica
    // Una imagen le pertenece a un usuario yequipo
    public function imageable()
    {
        return $this->morphTo();
    }
}
