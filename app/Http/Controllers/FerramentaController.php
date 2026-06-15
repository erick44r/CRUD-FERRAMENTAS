<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Request\FerramentaRequest;
use Illuminate\Support\Facades\Storage;

class FerramentaController extends Controller
{
    public function index()
    {
        $ferramentas = Ferramenta::latest()->paginate(10);
        return view('ferramentas.index', compact('ferramentas'));
    }

    public function create()
    {
        return view('feramentas.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validated();

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('ferramentas', 'public');
        }

        Ferramenta::create($dados);

        return redirect()->route('ferramentas.index')
            ->with('sucess', 'Ferramenta cadastrada com sucesso!');
    }

    public function show(string $id)
    {
        return view('ferramentas.show', compact('ferramenta'));
    }

    public function edit(string $id)
    {
        return view('ferramentas.edit', compact('feramenta'));
    }

    public function update(Request $request, string $id)
    {
        $dados = $request->validated();

        if ($request->hasFile('imagem')) {
            if ($ferramenta->imagem) {
                Storage::disk('public')->delete($ferramenta->imagem);
            }
            $dados['imagem'] = $request->file('imagem')->store('ferramentas', 'public');
        } else {
            unset($dados['imagem']);
        }

        $ferramenta->update($dados);

        return redirect()->route('ferramentas.index')
            ->with('success', 'Ferramenta atualizada com sucesso!');     
    }

    public function destroy(string $id)
    {
        if ($feramenta->imagem) {
            Storage::disk('public')->delete($ferramena->imagem);
        }

        $ferramenta->delete();

        return redirect()->route('ferramentas.index')
            ->with('sucess', 'Ferramenta ecluída com sucesso!');
    }
}
