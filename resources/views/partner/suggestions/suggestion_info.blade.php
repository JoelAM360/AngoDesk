@extends('layouts.layout')

@section('title', 'Termos de Uso - Contrato de Parceria')

@section('content')
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #f8fafc;
            --accent-color: #3b82f6;
            --success-color: #22c55e;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --text-color: #1e293b;
        }

        .terms-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 30px;
        }

        .terms-header {
            margin-bottom: 25px;
            text-align: center;
        }

        .terms-header h1 {
            font-size: 1.8rem;
            color: var(--primary-color);
        }

        .terms-content {
            height: 400px;
            overflow-y: auto;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #f8fafc;
            margin-bottom: 25px;
        }

        .terms-acceptance {
            padding: 20px;
            border-radius: 8px;
            background-color: #f0f9ff;
            border-left: 4px solid var(--accent-color);
            margin-bottom: 25px;
        }

        .terms-actions {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .terms-actions .btn {
            padding: 10px 30px;
            font-weight: 500;
        }

        .company-info {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8fafc;
            border-radius: 8px;
        }

        .company-logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
            background-color: #fff;
            border-radius: 8px;
            padding: 5px;
            margin-right: 15px;
        }

        h2 {
            font-size: 1.4rem;
            color: var(--primary-color);
            margin-top: 20px;
            margin-bottom: 15px;
        }

        h3 {
            font-size: 1.2rem;
            color: #333;
            margin-top: 15px;
            margin-bottom: 10px;
        }

        .terms-content p {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .terms-content ul {
            margin-bottom: 15px;
            padding-left: 20px;
        }

        .terms-content li {
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .alert {
            border-radius: 8px;
        }
    </style>

    <div class="terms-container">
        <div class="terms-header">
            <h1>Ganhe Até 15.000AOA de licenças de IA grátis</h1>
            <p class="text-muted">Por favor, leia atentamente os termos abaixo antes de prosseguir</p>
        </div>

        <div class="terms-content">
            <h2>INDICAÇÃO DE PARCERIA</h2>

            <h3>1. COMO FUNCIONA?</h3>
            <ul>
                <li>Indique 3 Parceiros e ganhe 3 licenças de IA grátis(Mesmo que não fechem)</li>
                <li>
                    Cada parceiro indicado que fechar com gente, receba:
                    <ol>
                        <li>Duas licenças de IA grátis</li>
                        <li>Uma licenças do Angomanage grátis</li>
                    </ol>
                </li>
                <li> Sem limites de ganhos, quanto mais indicar, mais beneficos recebe!</li>
            </ul>

            <h3>2. COMO PARTICIPAR</h3>
            <ul>
                <li>Clique no botão "Prosseguir" abaixo</li>
                <li>Preencha indique os Parceiros preenchendo o formulario de indicação</li>
                <li>Prontos! Seus beneficios já começam a contar</li>
            </ul>

            <p>O Parceiro declara ter lido, compreendido e concordado com todos os termos e condições estabelecidos neste
                Contrato.</p>

        </div>

        <div class="terms-acceptance">
            <a href="{{ route('suggestion.create')}}" class="btn btn-primary">
                <i class="fas fa-check-circle me-2"></i>Aceitar Termos e Prosseguir
            </a>
        </div>
    </div>
@endsection