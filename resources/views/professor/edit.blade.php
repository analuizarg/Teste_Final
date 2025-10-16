@extends('layouts.app')
@section('title', 'Dados do Professor')
@section('content')
    <h1>Editar Aluno</h1>
    <form action="{{ route("professor.update", $professor->id) }}" method="post">
        @csrf
        @method('PUT')
        <label for="">Nome</label>
            <input type="text" name="nome" id="nome" value="{{ $professor->nome}}">
        <label for="">Disciplina</label>
            <input type="text" name="disciplina" id="disciplina" value="{{ $professor->disciplina}}">
        <label for="">Telefone</label>
            <input type="text" name="telefone" id="telefone" value="{{ $professor->telefone}}">
        <label for="">Email</label>
            <input type="text" name="email" id="email" value="{{ $professor->email}}">
        <label for="">Telefone</label>
            <input type="text" name="telefone" id="telefone" value="{{ $professor->telefone}}">
        <label for="">Email</label>
            <input type="text" name="email" id="email" value="{{ $professor->email}}">
        <label for="foto">Foto</label>
                <input type="file" name="foto" id="foto">
        <button type="submit">Cadastrar</button>
    </form>
@endsection