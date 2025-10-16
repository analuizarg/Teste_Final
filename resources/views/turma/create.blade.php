@extends('layouts.app')
@section('title', 'Dados da Turma')
@section('content')
</head>
<body>
    <h1>Cadastro de Turma</h1>
    <form action="{{ route('turma.store')}}" method="post">
        <div class="form-group">
        @csrf
        <label for="">Descrição</label>
        <input type="text" name="descricao" id="descricao" class="form-control">
        </div>

        <div class="form-group">
            <label for="nome" class="form-control">Curso</label>
            <select name="id_curso" id="id_curso">
                <option value="">Selecione</option>
                    @foreach ($cursos as $curso)
                <option value="{{ $curso->id}}">{{$curso->nome}}></option>
                    @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-info">Cadastrar</button>
    </form>
@endsection