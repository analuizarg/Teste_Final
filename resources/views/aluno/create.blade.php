@extends('layouts.app')
@section('title', 'Dados do Aluno')
@section('content')
</head>
<body>
    <h1>Cadastro de Aluno</h1>
    <form action="{{ route('aluno.store')}}" method="post" enctype="multipart/form-data"   >
        <div class="form-group">
        @csrf
        <label for="">Matrícula</label>
        <input type="text" name="matricula" id="matricula" class="form-control">
        </div>
        <div class="form-group">
        <label for="">Nome</label>
        <input type="text" name="nome" id="nome" class="form-control">
        </div>
        <br>
         <div class="form-group">
        <label for="">Email</label>
        <input type="text" name="email" id="email" class="form-control">
        </div>
        <div class="form-group">
        <label for="">Data de Nascimento</label>
        <input type="date" name="data" id="data" class="form-control">
        </div>
         <div class="form-group">
        <label for="">Telefone</label>
        <input type="text" name="telefone" id="telefone"class="form-control">
        </div>
<br> 
        <div>
            <div>
                <label for="foto">Foto</label>
                <input type="file" name="foto" id="foto">
            </div>
        </div>
        <div class="form-group">
            <label for="">Turma</label>
            <select name="id_turma" id="id_turma">
                <option value="">Selecione</option>
            @foreach ($turmas as $turma)
            <option value="{{ $turma->id}}">{{ $turma->descricao }}></option>
            @endforeach
            </select>
        </div>

        <br> <br>
        <button type="submit" class="btn btn-info">Cadastrar</button>
    </form>
@endsection