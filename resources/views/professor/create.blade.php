@extends('layouts.app')
@section('title', 'Dados do Professor')
@section('content')
</head>
<body>
    <h1>Cadastro de Professor</h1>
    <form action="{{ route('professor.store') }}" method="post" enctype="multipart/form-data"   >
        <div class="form-group">
        @csrf
        <label for="">Nome</label>
        <input type="text" name="nome" id="nome" class="form-control">
        </div>
        <div class="form-group">
        <label for="">Disciplina</label>
        <input type="text" name="disciplina" id="disciplina" class="form-control">
        <div class="form-group">
        <label for="">Telefone</label>
        <input type="text" name="telefone" id="telefone" class="form-control">
        <label for="">Email</label>
        <input type="text" name="email" id="email" class="form-control">
<br> 
        <div>
            <div>
                <label for="foto">Foto</label>
                <input type="file" name="foto" id="foto">
            </div>
        </div>
        <br>
        <button type="submit" class="btn btn-info">Cadastrar</button>
    </form>
@endsection