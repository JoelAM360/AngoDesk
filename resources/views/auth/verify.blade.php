@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Verifique o seu endereço de e-mail') }}</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ __('Um novo link de verificação foi enviado para o seu endereço de e-mail.') }}
                            </div>
                        @endif

                        <p>
                            {{ __('Antes de continuar, por favor verifique seu e-mail e clique no link de confirmação.') }}
                        </p>
                        <p>
                            {{ __('Se você não recebeu o e-mail') }},
                        </p>

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Reenviar email de verificação</button>
                    </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
