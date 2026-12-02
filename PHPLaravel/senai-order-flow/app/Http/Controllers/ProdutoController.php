<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

final class ProdutoController extends Controller
{
    // Lista os produtos com suas categorias.
    public function index(): View
    {
        $produtos = Produto::with('categoria')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('produtos.index', compact('produtos'));
    }

    // Abre o formulário de cadastro.
    public function create(): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('produtos.create', compact('categorias'));
    }

    // Salva um novo produto.
    public function store(StoreProdutoRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')
                ->store('produtos', 'public');
        }

        Produto::create($dados);

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto cadastrado com segurança!');
    }

    // Abre o formulário de edição.
    public function edit(Produto $produto): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('produtos.edit', compact('produto', 'categorias'));
    }

    // Atualiza os dados do produto.
    public function update(
        UpdateProdutoRequest $request,
        Produto $produto
    ): RedirectResponse {
        $dados = $request->validated();

        if ($request->hasFile('imagem')) {
            if ($produto->imagem) {
                Storage::disk('public')->delete($produto->imagem);
            }

            $dados['imagem'] = $request->file('imagem')
                ->store('produtos', 'public');
        }

        $produto->update($dados);

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }
}
