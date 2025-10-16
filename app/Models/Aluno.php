<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    //
    protected $table = 'aluno';
    protected $fillable = ['matricula', 'nome', 'email', 'data', 'foto'];
    public $timestamps = false;

    public function turmas()
    {
        return $this->belongsToMany(Turma::class);
    }

    public function contatoAluno()
    {
        return $this->hasOne(contatoAluno::class);
    }
}
