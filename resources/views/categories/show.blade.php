@extends('layouts.main')

@section('content')
<div class="container-loja" style="padding: 20px;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('categories.index') }}" class="button">← Voltar às Categorias</a>
    </div>

    <h1>Categoria: {{ $categoria->name }}</h1>
    <p>Total de produtos nesta categoria: <strong>{{ $categoria->products_count ?? $categoria->products->count() }}</strong></p>

    <hr style="margin: 20px 0; border-color: var(--cor-borda);">

    <h2>Produtos desta Categoria</h2>

    @if($categoria->products->isEmpty())
        <p class="sem-resultados">Ainda não existem produtos registados nesta categoria.</p>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 15px;">
            @foreach($categoria->products as $produto)
                <div style="border: 1px solid var(--cor-borda); border-radius: 8px; padding: 15px; background: var(--cor-cartao);">
                    <img src="{{ $produto->image ? (\Illuminate\Support\Str::startsWith($produto->image, 'http') ? $produto->image : asset($produto->image)) : asset('img/sem-foto.jpg') }}"
                         alt="{{ $produto->name }}"
                         style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px; margin-bottom: 10px;">
                    <h3 style="margin: 0 0 6px;">{{ $produto->name }}</h3>
                    <p style="font-weight: bold; color: #0f766e; margin: 0 0 10px;">{{ number_format($produto->price, 2, ',', '.') }} €</p>
                    <a href="{{ route('products.show', $produto->id) }}" class="button" style="display: inline-block;">Ver Detalhes</a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
