<?php

namespace App\Http\Controllers;

use App\Models\Ferramenta;
use Illuminate\Http\Request;
use App\Http\Requests\FerramentaRequest;
use Illuminate\Support\Facades\Storage;

class FerramentaController extends Controller
{
    public function index()
    {
        $ferramentas = Ferramenta::paginate(10);
        return view('ferramentas.index', compact('ferramentas'));

    $busca = request('busca');

    $ferramentas = Ferramenta::when($busca, function ($query) use ($busca) {
        $query->where('nome', 'like', "%{$busca}%")
              ->orWhere('marca', 'like', "%{$busca}%")
              ->orWhere('categoria', 'like', "%{$busca}%");
    })->latest()->get();

    return view('ferramentas.index', compact('ferramentas'));
}


    public function create()
    {
        return view('ferramentas.create');
    }

    public function store(FerramentaRequest $request)
    {
        $dados = $request->validated();

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('ferramentas', 'public');
        }

        Ferramenta::create($dados);

        return redirect()->route('ferramentas.index')
            ->with('success', 'Ferramenta cadastrada com sucesso!');
    }

    public function show(Ferramenta $ferramenta)
    {
        return view('ferramentas.show', compact('ferramenta'));
    }

    public function edit(Ferramenta $ferramenta)
    {
        return view('ferramentas.edit', compact('ferramenta'));
    }

    public function update(FerramentaRequest $request, Ferramenta $ferramenta)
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

    public function destroy(Ferramenta $ferramenta)
    {
        if ($ferramenta->imagem) {
            Storage::disk('public')->delete($ferramenta->imagem);
        }

        $ferramenta->delete();

        return redirect()->route('ferramentas.index')
            ->with('sucess', 'Ferramenta ecluída com sucesso!');
    }
}
