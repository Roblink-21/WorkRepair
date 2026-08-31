<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class followUp extends Model
{
    /** @use HasFactory<\Database\Factories\FollowUpFactory> */
    use HasFactory;

    protected $fillable = [
        'order_id',
        'start_date',
        'finish_date',
        'description',
        'state',
    ];

    //relacion de uno a uno
    // Un seguimiento le pertenece a un reporte
    public function order()
    {
        return $this->hasOne(Order::class); 
    }

    public function documents()
   {
        return $this->morphMany(Documents::class, 'documentable');
   }
}