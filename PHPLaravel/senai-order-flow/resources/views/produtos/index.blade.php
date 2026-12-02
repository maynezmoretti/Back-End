
@extends('layouts.app')

@section('titulo', 'Produtos | SENAI Order Flow')

@section('content')

<style>
    .produtos-page {
        color: #f8fafc;
    }

    .produtos-topo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .produtos-topo h2 {
        font-size: 1.8rem;
        margin: 0 0 6px;
    }

    .produtos-topo p {
        color: #94a3b8;
        margin: 0;
        font-size: 0.9rem;
    }

    .btn-novo {
        background: #0284c7;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-novo:hover {
        background: #0369a1;
    }

    .mensagem-sucesso {
        background: #064e3b;
        color: #a7f3d0;
        padding: 13px 16px;
        border: 1px solid #047857;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .produtos-card {
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 10px;
        padding: 20px;
        overflow-x: auto;
    }

    .produtos-tabela {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .produtos-tabela th {
        color: #94a3b8;
        background: #0f172a;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 15px 12px;
    }

    .produtos-tabela td {
        padding: 15px 12px;
        border-bottom: 1px solid #334155;
        color: #e2e8f0;
        font-size: 0.9rem;
        vertical-align: middle;
    }

    .produtos-tabela tr:last-child td {
        border-bottom: none;
    }

    .produtos-tabela tbody tr:hover {
        background: #263449;
    }

    .produto-imagem {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 7px;
        background: #0f172a;
    }

    .sem-imagem {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #334155;
        border-radius: 7px;
        color: #94a3b8;
        font-size: 0.7rem;
        text-align: center;
    }

    .produto-nome {
        font-weight: 600;
        color: #f8fafc;
    }

    .produto-sku {
        color: #38bdf8;
        font-weight: 600;
    }

    .produto-preco {
        font-weight: 600;
        white-space: nowrap;
    }

    .produto-estoque {
        display: inline-block;
        background: #064e3b;
        color: #6ee7b7;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .btn-editar {
        display: inline-block;
        color: #38bdf8;
        background: #0c4a6e;
        padding: 7px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .btn-editar:hover {
        background: #075985;
        color: white;
    }

    .produtos-vazio {
        text-align: center;
        color: #94a3b8;
        padding: 35px !important;
    }

    .produtos-paginacao {
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .produtos-topo h2 {
            font-size: 1.5rem;
        }

        .produtos-card {
            padding: 10px;
        }
    }
</style>

<div class="produtos-page">

    {{-- Cabeçalho da página --}}
    <div class="produtos-topo">
        <div>
            <h2>Catálogo de Produtos</h2>
            <p>Gerencie os produtos cadastrados no sistema.</p>
        </div>

        <a href="{{ route('produtos.create') }}" class="btn-novo">
            + Novo Produto
        </a>
    </div>

    {{-- Mensagem de sucesso --}}
    @if (session('sucesso'))
        <div class="mensagem-sucesso">
            {{ session('sucesso') }}
        </div>
    @endif

    {{-- Tabela de produtos --}}
    <div class="produtos-card">
        <table class="produtos-tabela">

            <thead>
                <tr>
                    <th>Imagem</th>
                    <th>SKU</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($produtos as $produto)
                    <tr>

                        <td>
                            @if ($produto->imagem)
                                <img
                                    src="{{ asset('storage/' . $produto->imagem) }}"
                                    alt="{{ $produto->nome }}"
                                    class="produto-imagem"
                                >
                            @else
                                <div class="sem-imagem">
                                    Sem foto
                                </div>
                            @endif
                        </td>

                        <td class="produto-sku">
                            {{ $produto->sku }}
                        </td>

                        <td class="produto-nome">
                            {{ $produto->nome }}
                        </td>

                        <td>
                            {{ $produto->categoria->nome ?? 'Sem categoria' }}
                        </td>

                        <td class="produto-preco">
                            R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}
                        </td>

                        <td>
                            <span class="produto-estoque">
                                {{ $produto->estoque }} un.
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('produtos.edit', $produto) }}"
                                class="btn-editar"
                            >
                                Editar
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="produtos-vazio">
                            Nenhum produto cadastrado até o momento.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Paginação --}}
    <div class="produtos-paginacao">
        {{ $produtos->links() }}
    </div>

</div>

@endsection
