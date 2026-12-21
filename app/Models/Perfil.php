<?php

namespace App\Models;

use Database\Factories\PerfilFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nombre_usuario', 'email', 'password_hash', 'biografia', 'foto_perfil'])]
#[Hidden(['password_hash'])]
class Perfil extends Authenticatable
{
    /** @use HasFactory<PerfilFactory> */
    use HasFactory, Notifiable;

    public const CREATED_AT = 'fecha_registro';

    public const UPDATED_AT = null;

    protected $table = 'perfiles';

    protected $primaryKey = 'id_perfil';

    protected $authPasswordName = 'password_hash';

    // El modelo de datos no tiene remember_token: sin "recordarme".
    protected $rememberTokenName = '';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_registro' => 'datetime',
            'password_hash' => 'hashed',
        ];
    }
}
