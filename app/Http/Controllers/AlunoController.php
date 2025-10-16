<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;
use App\Models\Turma;
use App\Models\TurmaAluno;

class AlunoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $alunos = Aluno::all();
      $alunosdatanas = Aluno::where('data', '2005-10-15')->get();
      $aniver = Aluno::where('data', '<', '2006-01-01')->get();
      $entre = Aluno::whereBetween('data',['2004-01-01', '2006-12-31'])->get();
      $silv = Aluno::where('nome','like','%Silva%')->get();
      $imei = Aluno::where('data','>', '2005-01-01')
    ->where('email','like','%@gmail.com%')
    ->get();
      return view('aluno.index', compact('alunos', 'alunosdatanas','aniver', 'entre', 'silv', 'imei'));
    }

    public function contato()
    {
        return view('aluno.contato');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $turmas = Turma::all();
        return view('aluno.create', compact ('turmas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $nome_arquivo = pathinfo($request->foto->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao_arquivo = $request->foto->getClientOriginalExtension();
        $foto = $nome_arquivo . '-' . time() . '.' .$extensao_arquivo;


        $request->foto->move(public_path('imagens'),$foto);

        $aluno = Aluno::create([
            'matricula' => $request->matricula,
            'nome' => $request->nome,
            'email' => $request->email,
            'data' => $request->data,
            'foto' => 'imagens/' .$foto
        ]) ;

        $aluno->turmas()->attach($request->turmas_id);

        $aluno->contatoAluno()->create([
            'telefone' => $request->telefone,
        ]);

        return redirect()->route('aluno.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
         $aluno = Aluno::find($id);
         return view('aluno.show', compact('aluno'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $aluno = Aluno::find($id);
        return view('aluno.edit', compact('aluno'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $foto = null;
        if ($request->hasFile('foto')) {
         $nome_arquivo = pathinfo($request->foto->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao_arquivo = $request->foto->getClientOriginalExtension();
        $foto = $nome_arquivo . '-' . time() . '.' .$extensao_arquivo;
        $request->foto->move(public_path(''),$foto);
         
        request->foto->move(public_path('imagens'),$foto);
        }
        
         $aluno = Aluno::find($id);
         $aluno->update([
            'matricula' => $request->matricula,
            'nome' => $request->nome,
            'email' => $request->email,
            'data' => $request->data,
            'foto' => 'imagens/' .$foto
         ]);
         $aluno->turmas()->syncwithoutDetaching($request->id_turma);

         $aluno->contatoAluno()->update([
            'telefone' => $request->telefone,
         ]);
         return redirect()->route('aluno.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $aluno = Aluno::find($id);
         $aluno->contatoAluno()->delete();
        $aluno->delete();
        return redirect()->route('aluno.index');
    }
}