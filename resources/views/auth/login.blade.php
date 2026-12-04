@extends('layouts.main')

@section('content')
    <div style="display: flex; justify-content: center; align-items: center; min-height: calc(100vh - 140px); padding: 90px 20px 90px;">
        <div style="background: rgba(255, 255, 255, 0.68); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 28px 32px; border-radius: 12px; width: 100%; max-width: 420px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);">
            <h2 style="margin-top: 0; margin-bottom: 20px; text-align: center;">Entrar</h2>

            <!-- Session Status -->
            <x-auth-session-status style="margin-bottom: 14px;" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div style="margin-bottom: 14px;">
                    <label for="email" style="display: block; margin-bottom: 6px; font-weight: 600;">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; background: rgba(255, 255, 255, 0.9);">
                    <x-input-error :messages="$errors->get('email')" style="margin-top: 6px; color: #b91c1c; font-size: 0.875rem;" />
                </div>

                <!-- Password -->
                <div style="margin-bottom: 14px;">
                    <label for="password" style="display: block; margin-bottom: 6px; font-weight: 600;">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; background: rgba(255, 255, 255, 0.9);">
                    <x-input-error :messages="$errors->get('password')" style="margin-top: 6px; color: #b91c1c; font-size: 0.875rem;" />
                </div>

                <!-- Remember Me -->
                <div style="margin-bottom: 18px;">
                    <label for="remember_me" style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="font-size: 0.9rem; text-decoration: underline;">
                            Forgot your password?
                        </a>
                    @endif

                    <button type="submit" class="btn-loja">
                        Entrar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
