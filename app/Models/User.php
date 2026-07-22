<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'role_id',
        'first_name',
        'last_name',
        'company',
        'personal_phone',
        'home_phone',
        'address',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relación de uno a muchos
    // Un usuario le pertenece un rol
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Relación de muchos a muchos
    // Un usuario puede tener varias ordenes
    public function Order()
    {
        return $this->hasMany(Order::class);
    }

    // Relación polimórfica uno a uno
    // Un usuario pueden tener una imagen
    public function image()
    {
        return $this->morphOne(Image::class,'imageable');
    }

    public function generateAvatarUrl(): string
    {
        $ui_avatar_api = "https://ui-avatars.com/api/?name=*+*&size=128";

        return Str::replaceArray(
            '*',
            [
                $this->first_name,
                $this->last_name
            ],
            $ui_avatar_api
        );
    }

    public function updateUIAvatar(string $avatar_url)
    {
        $user_image = $this->image;

        $image_path = $user_image->path;

        if (Str::startsWith($image_path, 'https://'))
        {
            $user_image->path = $avatar_url;
            $user_image->save();
        }
    }

    /**
     * Almacena/actualiza la imagen del usuario.
     *
     * @param  \Illuminate\Http\UploadedFile|string  $file  Archivo subido o path/URL
     * @param  string $folder Carpeta dentro del disco 'public' donde guardar la imagen
     * @return string|null La ruta guardada (relativa a public) o null en fallo
     */
    public function updateImage($file, string $folder = 'avatars'): ?string
    {
        // Manejar si se pasa una URL o path ya existente
        if (is_string($file) && (str_starts_with($file, 'http') || str_starts_with($file, '/'))) {
            $path = $file;
        } else {
            // Guardar el archivo en el disco public
            try {
                $storedPath = $file->store($folder, 'public');
                // Rutas públicas en Laravel suelen usarse como /storage/{$storedPath}
                $path = '/storage/' . $storedPath;
            } catch (\Throwable $e) {
                return null;
            }
        }

        // Actualizar o crear la relación image
        $image = $this->image;

        if ($image) {
            $image->path = $path;
            $image->save();
        } else {
            $this->image()->create([
                'path' => $path,
            ]);
        }

        return $path;
    }
}
