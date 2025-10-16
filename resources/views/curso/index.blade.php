@extends('layouts.app')
@section('title', 'Dados do Curso')
@section('content')
   <h1>Lista de Professor</h1> 
   <div>
            <h1>Não-Informática</h1>
        @foreach ($cursoinfo as $curso)
            <p>Nome: {{$curso->nome}}</p>
        @endforeach

          <h1>Nomes igual à Administração e Gestão</h1>
        @foreach ($admgest as $curso)
            <p>Nome: {{$curso->nome}}</p>
        @endforeach
 <table class="table table-bordered">
    <thead>
        <th>Cursos</th>
        <th>Opções</th>
    </thead>
    <tbody>
        @foreach($cursos as $curso)
        <tr>
        <td>{{$curso->nome}}</td>
             <td>
            <div class="d-flex">
         <div class="m-1"><a href="{{route('curso.edit', $curso->id)}}" class="btn btn-primary">Editar</a></div>
          <div class="m-1"><a href="{{route('curso.show', $curso->id)}}" class="btn btn-success">Visualizar</a></div>
         <form action="{{ route('curso.destroy', $curso->id)}}" method="post">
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
</body>
</html>