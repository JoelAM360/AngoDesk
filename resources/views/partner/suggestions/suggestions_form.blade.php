@extends('layouts.layout')

@section('title', 'Indicações')

@section('content')
    <style>
    :root {
      --sidebar-width: 250px;
      --primary-blue: #0d6efd;
      --hover-blue: #0b5ed7;
      --bg-light-blue: #f7faff;
      --border-soft: #e6ecf5;
      --text-muted: #6c757d;
    }

    .header {
      background-color: #fff;
      padding: 16px 20px;
      margin-bottom: 20px;
      border-radius: 12px;
      border: 1px solid var(--border-soft);
      box-shadow: 0 6px 18px rgba(13, 110, 253, 0.06);
    }

    .partner-form {
      background-color: #fff;
      padding: 24px;
      border-radius: 12px;
      border: 1px solid var(--border-soft);
      box-shadow: 0 10px 30px rgba(20, 30, 50, 0.06);
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary-blue), #1a73e8);
      border: none;
      border-radius: 10px;
      padding: 10px 16px;
      transition: transform .08s ease, box-shadow .2s ease;
      box-shadow: 0 8px 18px rgba(13,110,253,.25);
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, var(--hover-blue), #1864d9);
      transform: translateY(-1px);
      box-shadow: 0 10px 22px rgba(13,110,253,.35);
    }

    .header-actions .btn { padding: 8px 16px; border-radius: 20px; }
    .alert-container { margin-bottom: 20px; }
    .form-label { font-weight: 600; color: #2b2f33; }

    .form-control, .form-select {
      background-color: var(--bg-light-blue);
      border-color: var(--border-soft);
      border-radius: 10px;
    }
    .form-control:focus, .form-select:focus {
      background-color: #fff;
      box-shadow: 0 0 0 .25rem rgba(13,110,253,.15);
      border-color: var(--primary-blue);
    }

    .indicacao-card { background: #fff; border: 1px dashed var(--border-soft); border-radius: 12px; padding: 16px; position: relative; }
    .indicacao-title { font-size: 1.05rem; font-weight: 700; color: #1f2937; display: flex; align-items: center; gap: 8px; margin-bottom: 12px; }
    .indicacao-badge { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 50%; background: var(--primary-blue); color: #fff; font-weight: 700; box-shadow: 0 6px 16px rgba(13,110,253,.25); }
    .divider-soft { height: 1px; background: var(--border-soft); margin: 10px 0 16px; }
    .help-text { color: var(--text-muted); font-size: .9rem; }
    .add-more-wrap { display: flex; gap: 10px; align-items: center; }
    .add-limit { color: var(--text-muted); font-size: .9rem; }
    </style>

    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0">Cadastro de Parceiro</h4>
        <p class="text-muted mb-0">Preencha os dados para cadastrar um novo parceiro</p>
      </div>
      <div class="header-actions">
        <a href="{{ route('suggestion.index') }}" class="btn btn-outline-secondary">
          <i class="fas fa-list me-2"></i>Minhas Indicações
        </a>
      </div>
    </div>

    <div class="partner-form">

      <div class="alert-container">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
          </div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Por favor, corrija os seguintes erros:</strong>
            <ul class="mb-0 mt-2">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
          </div>
        @endif
      </div>

      <div class="mt-3 mb-2 add-more-wrap">
        <button type="button" id="btnAddTop" class="btn btn-primary" onclick="addForm(event)">
          <i class="fas fa-plus me-1"></i> Adicionar Indicação
        </button>
        <span class="add-limit">Você pode indicar até 3 contatos.</span>
      </div>

      <form id="partnerForm" method="POST" action="{{ route('suggestion.store') }}" class="needs-validation" enctype="multipart/form-data" novalidate>
        @csrf

        <div id="indicacao1">
          <x-form-suggestions title="Informações da 1º Indicação" />
        </div>

        <div class="mt-2 d-none" id="indicacao2">
          <x-form-suggestions title="Informações da 2º Indicação" />
        </div>

        <div class="mt-2 d-none" id="indicacao3">
          <x-form-suggestions title="Informações da 3º Indicação" :end="true" />
        </div>

        <div class="mb-2 help-text">Preencha pelo menos uma indicação. Você pode adicionar mais duas.</div>

        <div class="mt-3 d-flex justify-content-end gap-2">
          <button type="button" id="btnAddBottom" class="btn btn-outline-primary" onclick="addForm(event)">
            <i class="fas fa-plus me-1"></i> Adicionar mais
          </button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane me-1"></i> Enviar indicações
          </button>
        </div>
      </form>
    </div>
@endsection

@section('scripts')
<script>
  let count = 1;

  function todosCamposPreenchidos(parentElement) {
    const campos = parentElement.querySelectorAll('input[required]');
    for (let campo of campos) {
      if (!campo.value || campo.value.trim() === '') {
        campo.classList.add('is-invalid');
        campo.focus();
        return false;
      } else {
        campo.classList.remove('is-invalid');
      }
    }
    return true;
  }

  async function addForm(event) {
    const indicacaoAtual = document.getElementById('indicacao' + count);

    if (!todosCamposPreenchidos(indicacaoAtual)) {
      alert('Preencha todos os campos obrigatórios antes de adicionar outra indicação.');
      return;
    }

    const valido = await verificarIndicacoes(indicacaoAtual);
    if (!valido) return;

    if (count === 1) {
      document.getElementById('indicacao2').classList.remove('d-none');
      const firstInput = indicacao2.querySelector('input');
      if (firstInput) firstInput.focus();
    } else if (count === 2) {
      document.getElementById('indicacao3').classList.remove('d-none');
      const firstInput = indicacao3.querySelector('input');
      if (firstInput) firstInput.focus();

      // Desabilita botão que acionou (se existir) e o botão de baixo
      if (event && event.target) {
        event.target.disabled = true;
        event.target.innerText = 'Limite atingido';
      }
      const btnAddTop = document.getElementById('btnAddTop');
      const btnAddBottom = document.getElementById('btnAddBottom');
      [btnAddTop, btnAddBottom].forEach(btn => {
        if (btn) { btn.disabled = true; btn.innerText = 'Limite atingido'; }
      });
    }
    if (count < 3) count++;
  }

  async function verificarIndicacoes(element) {
    const telefoneInput = element.querySelector('[name="telefone[]"]');
    const emailInput = element.querySelector('[name="email[]"]');

    const telefone = encodeURIComponent(telefoneInput?.value || '');
    const email = encodeURIComponent(emailInput?.value || '');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const url = `/check_partner?telefone=${telefone}&email=${email}`;

    try {
      const response = await fetch(url, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        }
      });

      if (!response.ok) throw new Error(`Erro na requisição: ${response.status}`);

      const data = await response.json();

      if (data.emailExiste || data.telefoneExiste) {
        alert('Este parceiro já foi indicado!');
        element.querySelector('input')?.focus();
        return false;
      } else if (data.empresaExiste) {
        alert('Esta empresa já existe no AngoManage!');
        element.querySelector('input')?.focus();
        return false;
      }

      return true;
    } catch (error) {
      console.error('Erro na verificação:', error);
      return false;
    }
  }

  function peloMenosUmaIndicacaoValida() {
    const blocos = [
      document.getElementById('indicacao1'),
      document.getElementById('indicacao2'),
      document.getElementById('indicacao3')
    ];
    let validas = 0;
    for (const bloco of blocos) {
      if (!bloco || bloco.classList.contains('d-none')) continue;
      const nome = bloco.querySelector('[name="nome[]"], [name="nome"]');
      const telefone = bloco.querySelector('[name="telefone[]"], [name="telefone"]');
      const email = bloco.querySelector('[name="email[]"], [name="email"]');
      const nomeOk = !!(nome && nome.value.trim());
      const telOk = !!(telefone && telefone.value.trim());
      const emailOk = !!(email && email.value.trim());
      if (nomeOk && (telOk || emailOk)) validas++;
    }
    return validas >= 1;
  }

  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('partnerForm');
    form.addEventListener('submit', async (e) => {
      if (!peloMenosUmaIndicacaoValida()) {
        e.preventDefault();
        alert('Informe pelo menos uma indicação válida: Nome + (Telefone ou Email).');
        return false;
      }
    });
  });
</script>
@endsection