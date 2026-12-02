@extends('layouts.main')

@section('content')
    <div class="container-loja">
        <div class="cabecalho-seccao">
            <h1>Categorias</h1>
            @if(Auth::user()?->is_admin)
                <a href="{{ route('categories.create') }}" class="btn-loja">+ Nova Categoria</a>
            @endif
        </div>

        @if(session('success'))
            <div class="alerta-sucesso">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alerta-erro">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="tabela-loja">
                <thead>
                    <tr>
                        <th>Nome da Categoria</th>
                        <th>Nº de Produtos</th>
                        @if(Auth::user()?->is_admin)
                            <th class="col-acoes">Ações</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>
                                <a href="{{ route('categories.show', $category->id) }}" class="link-produto">
                                    <strong>{{ $category->name }}</strong>
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('categories.products', $category->id) }}">
                                    {{ $category->products_count ?? $category->products->count() }}
                                </a>
                            </td>
                            @if(Auth::user()?->is_admin)
                                <td class="col-acoes acoes-links">
                                    <a href="{{ route('categories.edit', $category->id) }}">Editar</a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="form-eliminar" onsubmit="return confirm('Eliminar esta categoria?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
