@extends('layouts.app')
@section('title', 'Dados da Turma')
@section('content')
   <h1>Lista de Turma</h1> 
     <h1>Turmas com ID maior que 10</h1>
        @foreach ($maiorq as $turma)
            <p>Nome: {{$turma->descricao}}</p>
        @endforeach

        <h1>Quantidade de turmas: {{$contar}}</h1>

 <table class="table table-bordered">
    <thead>
        <th>Descrição</th>
        <th>Opções</th>
    </thead>
    <tbody>
        @foreach($turmas as $turma)
        <tr>
        <td>{{$turma->descricao}}</td>
        <td>
        
            <div class="d-flex">
         <div class="m-1"><a href="{{route('turma.edit', $turma->id)}}" class="btn btn-primary">Editar</a></div>
          <div class="m-1"><a href="{{route('turma.show', $turma->id)}}" class="btn btn-success">Visualizar</a></div>
         <form action="{{ route('turma.destroy', $turma->id)}}" method="post">
            @csrf
            @method('DELETE')
            <div class="m-1"><button type ="submit" class="btn btn-danger">Excluir</button></div>
         </form>
         </div>
        <td>
</tr>
        @endforeach
    </tbody>            
   </table>