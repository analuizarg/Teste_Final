@extends('layouts.app')
@section('title', 'Dados do Professor')
@section('content')
   <h1>Lista de Professor</h1> 
   <h1>Professor João Silva</h1>
        @foreach ($josi as $professor)
            <p>Nome: {{$professor->nome}}</p>
        @endforeach
 <table class="table table-bordered">
    <thead>
        <th>Nome</th>
        <th>Disciplina</th>
        <th>Telefone</th>
        <th>Email</th>
        <th>Opções</th>
    </thead>
    <tbody>
        @foreach($professores as $professor)
        <tr>
        <td>{{$professor->nome}}</td>
        <td>{{$professor->disciplina}}</td>
        <td>{{$professor->contatoProfessor?->telefone}}</td>
        <td>{{$professor->contatoProfessor?->email}}</td>
             <td>
            <div class="d-flex">
         <div class="m-1">
         <a class="btn btn-primary" href="{{route('professor.edit', $professor->id)}}">Editar</a>
         </div>
          <div class="m-1">
            <a href="{{route('professor.show', $professor->id)}}" class="btn btn-success">Visualizar</a>
         </div>
          <div class="m-1">
         <form action="{{ route('professor.destroy', $professor->id)}}" method="post">
</div>
            @csrf
            @method('DELETE')
           <button type ="submit" class="btn btn-danger">Excluir</button>
         </form>
         </div>
        <td>
</tr>
        @endforeach
    </tbody>            
   </table>

