<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Documents extends Model
{
    /** @use HasFactory<\Database\Factories\DocumentsFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'path',
        'mime_type',
        'size'
    ];

    public function documentable()
   {
        return $this->morphTo();
   }

   // Accessor para obtener la URL pública del archivo
    public function getUrlAttribute(): string
    {
        return $this->path ? Storage::url($this->path) : '';
    }
}
