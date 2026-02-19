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
            <h1>Termos de Uso e Contrato de Parceria</h1>
            <p class="text-muted">Por favor, leia atentamente os termos abaixo antes de prosseguir</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="company-info">
            @if($partner->logo)
                <img src="{{ $partner->logo_url }}" alt="{{ $partner->company_name }}" class="company-logo">
            @else
                <div class="company-logo d-flex justify-content-center align-items-center">
                    <i class="fas fa-building text-muted"></i>
                </div>
            @endif
            <div>
                <h5 class="mb-1">{{ $partner->company_name }}</h5>
                <p class="mb-0 text-muted">{{ $partner->responsible_name }}</p>
            </div>
        </div>

        <div class="terms-content">
            <h2>CONTRATO DE PARCERIA</h2>
            <p>Este contrato de parceria ("Contrato") é celebrado entre o administrador do sistema e
                {{ $partner->company_name }}, representada por {{ $partner->responsible_name }} ("Parceiro").</p>

            <h3>1. OBJETO DO CONTRATO</h3>
            <p>O presente Contrato tem como objeto estabelecer os termos e condições para a parceria entre as partes,
                visando a utilização do sistema de gestão por parte do Parceiro.</p>

            <h3>2. OBRIGAÇÕES DO PARCEIRO</h3>
            <ul>
                <li>Utilizar o sistema de acordo com sua finalidade específica;</li>
                <li>Manter a confidencialidade de todas as informações obtidas através do sistema;</li>
                <li>Não ceder, sublicenciar, vender, alugar ou transferir os direitos de uso do sistema;</li>
                <li>Respeitar os direitos de propriedade intelectual relacionados ao sistema;</li>
                <li>Reportar imediatamente quaisquer falhas ou problemas identificados no sistema;</li>
                <li>Manter suas informações cadastrais sempre atualizadas;</li>
                <li>Responsabilizar-se pela veracidade e exatidão das informações inseridas no sistema.</li>
            </ul>

            <h3>3. OBRIGAÇÕES DO ADMINISTRADOR</h3>
            <ul>
                <li>Disponibilizar o acesso ao sistema conforme o nível de parceria estabelecido;</li>
                <li>Oferecer suporte técnico durante o horário comercial;</li>
                <li>Garantir a confidencialidade dos dados inseridos pelo Parceiro;</li>
                <li>Realizar backups periódicos para garantir a segurança dos dados;</li>
                <li>Notificar previamente sobre atualizações programadas do sistema;</li>
                <li>Fornecer treinamento básico sobre a utilização do sistema, se necessário.</li>
            </ul>

            <h3>4. VIGÊNCIA E RESCISÃO</h3>
            <p>Este Contrato terá vigência conforme o prazo estabelecido no cadastro do Parceiro, podendo ser renovado
                mediante acordo entre as partes. O Contrato poderá ser rescindido nas seguintes situações:</p>
            <ul>
                <li>Por iniciativa de qualquer das partes, mediante notificação prévia de 30 (trinta) dias;</li>
                <li>Por descumprimento de qualquer cláusula contratual;</li>
                <li>Em caso de falência, recuperação judicial ou dissolução de qualquer das partes;</li>
                <li>Por força maior ou caso fortuito que impeça a continuidade das atividades por mais de 60 (sessenta)
                    dias.</li>
            </ul>

            <h3>5. CONFIDENCIALIDADE</h3>
            <p>As partes se comprometem a manter sigilo sobre todas as informações a que tiverem acesso em decorrência deste
                Contrato, não podendo divulgá-las a terceiros sem prévia autorização por escrito da outra parte.</p>

            <h3>6. DISPOSIÇÕES GERAIS</h3>
            <p>O presente Contrato constitui o acordo integral entre as partes, substituindo quaisquer acordos anteriores.
                Quaisquer alterações deverão ser feitas por escrito e assinadas por ambas as partes.</p>

            <p>O Parceiro declara ter lido, compreendido e concordado com todos os termos e condições estabelecidos neste
                Contrato.</p>

            <p>O aceite eletrônico destes termos tem o mesmo valor jurídico de um contrato assinado fisicamente.</p>
        </div>

        <div class="terms-acceptance">
            <form action="{{ route('partners.terms.accept') }}" method="POST">
                @csrf
                <div class="form-check">
                    <input class="form-check-input @error('accept_terms') is-invalid @enderror" type="checkbox"
                        id="accept_terms" name="accept_terms" value="1">
                    <label class="form-check-label" for="accept_terms">
                        Eu, <strong>{{ $partner->responsible_name }}</strong>, representante legal da empresa
                        <strong>{{ $partner->company_name }}</strong>, declaro que li e concordo com todos os termos e
                        condições de uso estabelecidos neste contrato.
                    </label>
                    @error('accept_terms')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="terms-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check-circle me-2"></i>Aceitar Termos e Prosseguir
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection