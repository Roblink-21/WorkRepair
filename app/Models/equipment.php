<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class equipment extends Model
{
    /** @use HasFactory<\Database\Factories\EquipmentFactory> */
    use HasFactory,  HasImage, HasApiTokens;

    protected $fillable = [
        'name',
        'codeEquipment',
        'typeEquipment',
        'brand',
        'model',
        'customer_id',
    ];
    // Relación polimórfica uno a uno
    // Una  orden pueden tener varias imagenes
    public function images()
    {
        return $this->morphMany(Image::class,'imageable');
    }

     // Relación de uno a uno
    // Un equipo le pertenece a una orden
    public function order()
    {
        return $this->hasOne(Order::class);
    }
    
    // Relación de uno a muchos
    // Un cliente puede tener varios equipos
    public function customer(){
        return $this->belongsTo(customer::class);
    }

}
