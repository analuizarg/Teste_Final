@extends('layouts.app')
@section('title', 'Dados do Curso')
@section('content')
    <h1>Editar Curso</h1>
    <form action="{{ route('curso.update', $curso->id) }}" method="post">
        @csrf
        @method('PUT')
        <label for="">Nome</label>
            <input type="text" name="nome" id="nome" value="{{ $curso->nome}}">
        <button type="submit">Cadastrar</button>
    </form>
@endsection