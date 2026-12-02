@extends('layouts.main')

@section('title', 'Loja de Animais — Contacto')

@section('content')
    <div class="container-loja" style="max-width: 700px;">
        <div style="padding: 2rem; background: var(--cor-cartao); border: 1px solid var(--cor-borda); border-radius: 10px;">
            <h1 style="margin-top: 0; color: var(--cor-primaria);">Contacta-nos</h1>
            <p style="color: var(--cor-texto-suave);">
                Tens alguma dúvida sobre os nossos produtos ou encomendas? Envia-nos uma mensagem ou contacta-nos diretamente através do email <strong>contacto@loja.pt</strong>.
            </p>

            @if(session('success'))
                <div class="alerta-sucesso">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alerta-erro">
                    <strong>Por favor, corrige os seguintes erros:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                @csrf

                <div>
                    <label for="contact_name" style="display: block; font-weight: 600; margin-bottom: 0.3rem;">O teu Nome * (mín. 2 caracteres)</label>
                    <input id="contact_name" type="text" name="name" value="{{ old('name') }}" required minlength="2" style="width: 100%; padding: 0.6rem; border: 1px solid var(--cor-borda); border-radius: 8px; background: rgba(255, 255, 255, 0.75);">
                    @error('name')
                        <span style="color: #991b1b; font-size: 0.85rem; font-weight: 500;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="contact_email" style="display: block; font-weight: 600; margin-bottom: 0.3rem;">O teu Email *</label>
                    <input id="contact_email" type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 0.6rem; border: 1px solid var(--cor-borda); border-radius: 8px; background: rgba(255, 255, 255, 0.75);">
                    @error('email')
                        <span style="color: #991b1b; font-size: 0.85rem; font-weight: 500;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="contact_message" style="display: block; font-weight: 600; margin-bottom: 0.3rem;">Mensagem * (mín. 5 caracteres)</label>
                    <textarea id="contact_message" name="message" rows="4" required minlength="5" style="width: 100%; padding: 0.6rem; border: 1px solid var(--cor-borda); border-radius: 8px; background: rgba(255, 255, 255, 0.75);">{{ old('message') }}</textarea>
                    @error('message')
                        <span style="color: #991b1b; font-size: 0.85rem; font-weight: 500;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="btn-loja">Enviar Mensagem</button>
                </div>
            </form>
        </div>
    </div>
@endsection
