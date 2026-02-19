@extends('layouts.auth')

@section('content')
    <div class="login-section" style="padding: 15px;">
        <div class="login-form">
            <form id="registerForm" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-1">
                    <label for="name" class="form-label">Nome</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                        value="{{ old('name') }}" required autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-1">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                        value="{{ old('email') }}" required autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-1">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                        required autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div>
                    <label for="password-confirm" class="form-label">Confirme a Senha</label>
                    <input type="password" class="form-control" id="password-confirm" name="password_confirmation" required
                        autocomplete="new-password">
                </div>
                <button type="submit" class="btn-entrar">REGISTRAR</button>
                </form>
                </div>
                </div>
@endsection
