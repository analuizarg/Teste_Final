@extends('layouts.app')
@section('title', 'Dados do Aluno')
@section('content')
    <h1>Editar Aluno</h1>
    <form action="{{ route('aluno.update', $aluno->id) }}" method="post">
        @csrf
        @method('PUT')
        <label for="">Matrícula</label>
            <input type="text" name="matricula" id="matricula" value="{{ $aluno->matricula}}">
        <label for="">Nome</label>
            <input type="text" name="nome" id="nome" value="{{ $aluno->nome}}">
        <label for="">Email</label>
            <input type="text" name="email" id="email" value="{{ $aluno->email}}">
        <label for="">Data de Nascimento</label>
            <input type="date" name="data" id="data" value="{{ $aluno->data_nascimento}}">
        <label for="">Telefone</label>
            <input type="telefone" name="telefone" id="telefone" value="{{ $aluno->telefone}}">

       <label for="foto">Foto</label>
       <input type="file" name="foto" id="foto">
       <img src="{{asset($aluno->foto)}}" alt="" style="max-width:400px">
       <label for="">Turma</label>
       <select name="id_turma" id="id_turma"></select>
        <button type="submit">Cadastrar</button>
    </form>
@endsection