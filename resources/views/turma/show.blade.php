@extends('layouts.app')
@section('title', 'Dados da Turma')
@section('content')
    <h1>Dados do Turma</h1>
    <p>Descrição: {{ $turma->descricao}}</p>
    <img src="{{ asset($turma->foto) }}" alt="" style="max-width: 400px">
@endsection