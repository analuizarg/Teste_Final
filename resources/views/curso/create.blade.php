@extends('layouts.app')
@section('title', 'Dados do Curso')
@section('content')
</head>
<body>
    <h1>Cadastro de Curso</h1>
    <form action="{{ route('curso.store')}}" method="post" enctype="multipart/form-data"   >
        <div class="form-group">
        @csrf
        <label for="">Nome</label>
        <input type="text" name="nome" id="nome" class="form-control">
        </div>
<br> 
        <button type="submit" class="btn btn-info">Cadastrar</button>
    </form>
@endsection