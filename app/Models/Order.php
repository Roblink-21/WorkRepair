<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected $fillable = [
        'name',
        'entry_date',
        'status',
        'description_trouble',
        'equipment_id',
        'user_id',
        'follow_up_id',
    ];

    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

     // Relación de uno a muchos
    // Un reporte le pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
   // Relación de uno a uno
    // Un reporte le pertenece a un usuario
    public function equipment()
    {
        return $this->belongsTo(equipment::class);
    }

    // Relación de uno a muchos
    // Un reporte le pertenece a un usuario
    public function followUp()
    {
        return $this->belongsTo(followUp::class);
    }

}
