<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class customer extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'firstname',
        'lastname',
        'phone',
        'email',
        'address',
    ];

        // Relación de uno a muchos
        // Un cliente puede tener varios equipos
        public function equipment(){
            return $this->hasMany(equipment::class);        
        }
}
