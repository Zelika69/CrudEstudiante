<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Curso
 *
 * @property $id
 * @property $nombre_curso
 * @property $descripcion
 * @property $duracion
 * @property $created_at
 * @property $updated_at
 *
 * @property CursoEstudiante[] $cursoEstudiantes
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Curso extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre_curso', 'descripcion', 'duracion'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cursoEstudiantes()
    {
        return $this->hasMany(\App\Models\CursoEstudiante::class, 'id', 'curso_id');
    }
    
}
