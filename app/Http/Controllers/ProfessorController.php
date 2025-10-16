<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professor;

class ProfessorController extends Controller
{
   public function index()
   {
    $professores = Professor::all();
    $josi = Professor::where('nome','like', 'João%')
    ->where('nome','like', '%Silva')
    ->get();
        return view('professor.index', compact('professores','josi'));
   }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('professor.create');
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
        $professor = Professor::create([
            'nome' => $request->nome,
            'disciplina' => $request->disciplina]);


        $professor->contatoProfessor()->create([
            'telefone' => $request->telefone,
            'email' => $request->email
            ]);


        return redirect()->route('professor.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
         $professor = Professor::find($id);
         return view('professor.show', compact('professor'));
    }

    
    public function edit(string $id)
    {
        //
        $professor = Professor::find($id);
        return view('professor.edit', compact('professor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
         $nome_arquivo = pathinfo($request->foto->getClientOriginalName(), PATHINFO_FILENAME);
        $extensao_arquivo = $request->foto->getClientOriginalExtension();
        $foto = $nome_arquivo . '-' . time() . '.' .$extensao_arquivo;
        $request->foto->move(public_path(''),$foto);
        
        $professor = Professor::find($id);
        $professor->update([
            'nome' => $request->nome,
            'disciplina' => $request->disciplina,
            'foto' => 'imagens/' .$foto
            
         ]);


         return redirect()->route('disciplina.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $professor = Professor::find($id);
        $professor->contatoProfessor()->delete();
        $professor->delete();
        return redirect()->route('professor.index');
    }
}
