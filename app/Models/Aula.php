<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;

    protected $fillable = [
        'curso_id',
        'data',
        'tipo',
        'titulo',
        'descricao',
        'material_pdf',
        'material_nome',
    ];

    protected $casts = [
        'data' => 'date',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function frequencias()
    {
        return $this->hasMany(Frequencia::class);
    }

    public function recuperacoes()
    {
        return $this->hasMany(Recuperacao::class);
    }

    public function materiais()
    {
        return $this->hasMany(AulaMaterial::class)->orderBy('ordem')->orderBy('id');
    }
}