@extends('layouts.app')
@section('title', 'Dados do Turma')
@section('content')
    <h1>Editar Turma</h1>
    <form action="{{ route("turma.update", $turma->id) }}" method="post">
        @csrf
        @method('PUT')
        <label for="">Descrição</label>
            <input type="text" name="descricao" id="descricao" value="{{ $turma->descricao}}">
            <label for="">Curso</label>
                <select name="id_curso" id="id_curso">
                    <option value="{{ $turma->id_curso}}" selected>{{ $turma->curso->nome}}></option>
                    @foreach ($cursos as $curso)
                    <option value="{{ $curso->id}}">{{ $curso->nome }}></option>
                    @endforeach
                </select>
        <button type="submit">Cadastrar</button>
    </form>
@endsection