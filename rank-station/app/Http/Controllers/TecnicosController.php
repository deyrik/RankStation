<?php

namespace App\Http\Controllers;

use App\Models\Tecnico;
use Illuminate\Http\Request;

class TecnicosController extends Controller
{
    public function index()
    {
        $tecnicos = Tecnico::all();
        $mensagemSucesso = session('mensagem');
        return view('tecnicos.index')
            ->with(compact('tecnicos', 'mensagemSucesso'));
    }

    public function create()
    {
        return view('tecnicos.create');
    }

    public function store(Request $request)
    {
        $tecnico = Tecnico::create($request->all());
        return to_route('tecnicos.index')
            ->with("mensagem", "Tecnico '$tecnico->nome' adicionado com sucesso!");
    }

    public function edit(Tecnico $tecnico)
    {
        return view('tecnicos.edit')
            ->with(compact('tecnico'));
    }

    public function update(Request $request, Tecnico $tecnico)
    {
        $tecnico->update($request->all());
        return to_route('tecnicos.index')
            ->with("mensagem", "Tecnico '$tecnico->nome' atualizado com sucesso!");
    }

    public function destroy(Tecnico $tecnico)
    {
        $tecnico->delete();
        return to_route('tecnicos.index')
            ->with('mensagem',"Técnico '$tecnico->nome' removido com sucesso!");
    }
}
