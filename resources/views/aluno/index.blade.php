@extends('layouts.app')
@section('title', 'Dados do Aluno')
@section('content')
   <h1>Lista de Aluno</h1> 
   <div>
            <h1>Alunos que fazem aniversário da data de 05/10/2025</h1>
        @foreach ($alunosdatanas as $aluno)
            <p>Nome: {{$aluno->nome}}</p>
        @endforeach
            <h1>Alunos que nasceram antes de 01/01/2006</h1>
        @foreach ($aniver as $aluno)
            <p>Nome: {{$aluno->nome}}</p>
        @endforeach
            <h1>Alunos que nasceram entre 2004/01/01 e 2006/12/31</h1>
        @foreach ($entre as $aluno)
            <p>Nome: {{$aluno->nome}}</p>
        @endforeach
            <h1>Alunos que tem Silva no nome</h1>
        @foreach ($silv as $aluno)
            <p>Nome: {{$aluno->nome}}</p>
        @endforeach
            <h1>Nasceram após 2005/01/01 e que tem email de domínio @gmail.com</h1>
        @foreach ($imei as $aluno)
            <p>Nome: {{$aluno->nome}}</p>
        @endforeach
</div>|
   <table class="table table-bordered">
    <thead>
        <th>Matrícula</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Data de Nascimento</th>
        <th>Opções</th>
    </thead>
    <tbody>
        @foreach($alunos as $aluno)
        <tr>
        <td>{{$aluno->matricula}}</td>
        <td>{{$aluno->nome}}</td>
        <td>{{$aluno->email}}</td>
        <td>{{$aluno->data}}</td>
        
        <td>
            <div class="d-flex">
         <div class="m-1"><a href="{{route('aluno.edit', $aluno->id)}}" class="btn btn-primary">Editar</a> </div>
          <div class="m-1"><a href="{{route('aluno.show', $aluno->id)}}" class="btn btn-success">Visualizar</a></div>
         <form action="{{ route('aluno.destroy', $aluno->id)}}" method="post">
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
@endsection