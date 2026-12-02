@extends('layouts.main')

@section('content')
    <div class="container-loja" style="max-width: 550px;">
        <h1>Criar Categoria</h1>

        <div id="createCategoryBox" class="form-box">
            <form id="createCategoryForm" method="POST" action="{{ route('categories.store') }}">
                @csrf

                <label for="name">Nome da Categoria * (mín. 3 caracteres)</label>
                <input id="name" name="name" type="text" placeholder="Nome da Categoria" value="{{ old('name') }}">

                @error('name')
                    <span class="erro-campo" style="color: #991b1b; font-size: 0.85rem; font-weight: 500;">{{ $message }}</span>
                @enderror

                <div class="form-buttons">
                    <a href="{{ route('categories.index') }}" class="button button-voltar">Voltar</a>
                    <button type="submit" class="button">Gravar</button>
                </div>
            </form>

            @if ($errors->any())
                <div class="erros-box">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
