<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Estudiante
 *
 * @property $id
 * @property $nombre
 * @property $apellido
 * @property $correo
 * @property $fecha_nacimiento
 * @property $created_at
 * @property $updated_at
 *
 * @property CursoEstudiante[] $cursoEstudiantes
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Estudiante extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre', 'apellido', 'correo', 'fecha_nacimiento'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cursoEstudiantes()
    {
        return $this->hasMany(\App\Models\CursoEstudiante::class, 'id', 'estudiante_id');
    }
    
}
