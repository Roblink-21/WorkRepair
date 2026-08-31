<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class image extends Model
{
    /** @use HasFactory<\Database\Factories\ImageFactory> */
    use HasFactory;

    /**
     * Campos permitidos para asignación masiva
     * Añadir 'path' porque se crea/actualiza mediante create()/fill()
     */
    protected $fillable = [
        'path'
    ];

     // Relación polimórfica
    // Una imagen le pertenece a un usuario y equipo
    public function imageable()
    {
        return $this->morphTo();
    }

     public function getUrl(): string
    {
        return Str::startsWith($this->path, 'https://')
            ? $this->path
             : Storage::url($this->path);
    }
}
