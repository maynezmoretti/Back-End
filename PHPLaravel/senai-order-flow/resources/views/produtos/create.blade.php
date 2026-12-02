
@extends('layouts.app')

@section('titulo', 'Novo Produto | SENAI Order Flow')

@section('content')

<style>
    .form-produto {
        max-width: 850px;
        margin: 0 auto;
        color: #f8fafc;
    }

    .form-cabecalho {
        margin-bottom: 25px;
    }

    .form-cabecalho h2 {
        font-size: 1.8rem;
        margin: 0 0 7px;
    }

    .form-cabecalho p {
        color: #94a3b8;
        margin: 0;
        font-size: 0.9rem;
    }

    .form-card {
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 12px;
        padding: 28px;
    }

    .form-grupo {
        margin-bottom: 21px;
    }

    .form-grupo label {
        display: block;
        color: #e2e8f0;
        font-size: 0.88rem;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-grupo input,
    .form-grupo select {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        background: #0f172a;
        border: 1px solid #475569;
        border-radius: 7px;
        color: #f8fafc;
        font-size: 0.9rem;
        outline: none;
    }

    .form-grupo input:focus,
    .form-grupo select:focus {
        border-color: #38bdf8;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.12);
    }

    .form-grupo input[type="file"] {
        cursor: pointer;
    }

    .form-grupo input[type="file"]::file-selector-button {
        background: #334155;
        color: #f8fafc;
        border: none;
        padding: 8px 12px;
        border-radius: 5px;
        margin-right: 12px;
        cursor: pointer;
    }

    .form-linha {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .form-ajuda {
        display: block;
        color: #94a3b8;
        font-size: 0.76rem;
        margin-top: 7px;
    }

    .form-erro {
        color: #fca5a5;
        font-size: 0.8rem;
        margin-top: 7px;
    }

    .form-alerta {
        background: #450a0a;
        border: 1px solid #991b1b;
        color: #fecaca;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 22px;
    }

    .form-alerta ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .form-acoes {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        border-top: 1px solid #334155;
        padding-top: 22px;
        margin-top: 10px;
    }

    .form-botao {
        display: inline-block;
        padding: 11px 19px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
    }

    .form-salvar {
        background: #0284c7;
        color: white;
    }

    .form-salvar:hover {
        background: #0369a1;
    }

    .form-cancelar {
        background: #334155;
        color: #e2e8f0;
    }

    .form-cancelar:hover {
        background: #475569;
    }

    @media (max-width: 600px) {
        .form-card {
            padding: 18px;
        }

        .form-linha {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-acoes {
            flex-direction: column-reverse;
        }

        .form-botao {
            text-align: center;
        }
    }
</style>

<div class="form-produto">

    <div class="form-cabecalho">
        <h2>Novo Produto</h2>
        <p>Preencha as informações para adicionar um produto ao catálogo.</p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div class="form-alerta">
                <strong>Não foi possível cadastrar o produto.</strong>

                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produtos.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-grupo">
                <label for="categoria_id">Categoria do produto</label>

                <select name="categoria_id" id="categoria_id">
                    <option value="">Selecione uma categoria</option>

                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}"
                            @selected(old('categoria_id') == $categoria->id)>
                            {{ $categoria->nome }}
                        </option>
                    @endforeach
                </select>

                @error('categoria_id')
                    <p class="form-erro">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-grupo">
                <label for="sku">Código SKU</label>

                <input type="text"
                       name="sku"
                       id="sku"
                       value="{{ old('sku') }}"
                       placeholder="Ex.: PRD-1042">

                <span class="form-ajuda">
                    Utilize o padrão PRD seguido de quatro números.
                </span>

                @error('sku')
                    <p class="form-erro">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-grupo">
                <label for="nome">Nome do produto</label>

                <input type="text"
                       name="nome"
                       id="nome"
                       value="{{ old('nome') }}"
                       placeholder="Digite o nome do produto">

                @error('nome')
                    <p class="form-erro">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-linha">

                <div class="form-grupo">
                    <label for="preco">Preço unitário (R$)</label>

                    <input type="number"
                           step="0.01"
                           name="preco"
                           id="preco"
                           value="{{ old('preco') }}"
                           placeholder="0,00">

                    @error('preco')
                        <p class="form-erro">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-grupo">
                    <label for="estoque">Estoque inicial</label>

                    <input type="number"
                           name="estoque"
                           id="estoque"
                           value="{{ old('estoque', 0) }}"
                           placeholder="Quantidade">

                    @error('estoque')
                        <p class="form-erro">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="form-grupo">
                <label for="imagem">Imagem do produto</label>

                <input type="file"
                       name="imagem"
                       id="imagem"
                       accept=".jpg,.jpeg,.png,.webp">

                <span class="form-ajuda">
                    Formatos permitidos: JPG, PNG e WEBP. Tamanho máximo: 2MB.
                </span>

                @error('imagem')
                    <p class="form-erro">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-acoes">
                <a href="{{ route('produtos.index') }}"
                   class="form-botao form-cancelar">
                    Cancelar
                </a>

                <button type="submit"
                        class="form-botao form-salvar">
                    Cadastrar produto
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
