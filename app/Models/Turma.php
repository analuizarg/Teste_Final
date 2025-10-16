<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    //
      protected $table = 'turma';
    protected $fillable = ['descricao', 'id_curso'];
    public $timestamps = false;

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
    public function alunos()
    {
        return $this->belongsToMany(Aluno::class, 'turma_aluno');
    }
}
