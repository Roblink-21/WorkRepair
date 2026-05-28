<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class customer extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerFactory> */
    use HasFactory;

        // Relación de uno a muchos
        // Un cliente puede tener varios equipos
        public function equipment(){
            return $this->hasMany(equipment::class);        
        }
}
