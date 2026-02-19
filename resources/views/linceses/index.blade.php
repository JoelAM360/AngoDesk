 @extends('layouts.layout')

 @section('title', 'Gerenciamento de Licenças')

 @section('page-title', 'Licenças')

 @section('content')
     <style>
         .loader-overlay {
             position: fixed;
             top: 0;
             left: 0;
             width: 100%;
             height: 100%;
             background: rgba(0, 0, 0, 0.4);
             display: flex;
             justify-content: center;
             align-items: center;
             z-index: 9999;
         }

         .spinner {
             width: 60px;
             height: 60px;
             border: 6px solid #f3f3f3;
             border-top: 6px solid #007bff;
             ;
             /* cor amarela */
             border-radius: 50%;
             animation: spin 1s linear infinite;
         }

         @keyframes spin {
             0% {
                 transform: rotate(0deg);
             }

             100% {
                 transform: rotate(360deg);
             }
         }

         .filter-bar {
             background-color: #fff;
             border-radius: 10px;
             padding: 15px;
             margin-bottom: 20px;
             box-shadow: var(--box-shadow);
         }

         .partner-card {
             background-color: #fff;
             border-radius: 10px;
             padding: 15px;
             margin-bottom: 20px;
             transition: transform 0.2s, box-shadow 0.2s;
         }

         .partner-card:hover {
             transform: translateY(-5px);
             box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
         }


         .license-card {
             background-color: #fff;
             border-radius: 10px;
             padding: 15px;
             margin-bottom: 20px;
             border-left: 4px solid #0d6efd;
             /* Azul para Activo */
         }

         .license-card.blocked {
             border-left-color: #ffc107;
             /* Amarelo para Bloqueado */
         }

         .license-card.expired {
             border-left-color: #dc3545;
             /* Vermelho para Expirado */
         }

         .logo-circle {
             width: 60px;
             height: 60px;
             background-color: #075e09;
             color: white;
             display: flex;
             align-items: center;
             justify-content: center;
             border-radius: 50%;
             margin-bottom: 10px;
             font-weight: bold;
         }

         .text-small {
             font-size: 0.85rem;
         }

         .partner-btn {
             background-color: #0d6efd;
             color: white;
             border: none;
             border-radius: 5px;
             padding: 8px 15px;
             cursor: pointer;
             width: 100%;
         }

         .partner-btn:hover {
             background-color: #0b5ed7;
         }

         .status-indicator {
             display: inline-block;
             width: 12px;
             height: 12px;
             border-radius: 50%;
             margin-right: 5px;
         }

         .status-indicator.active {
             background-color: #28a745;
             /* Verde para Activo */
         }

         .status-indicator.blocked {
             background-color: #ffc107;
             /* Amarelo para Bloqueado */
         }

         .status-indicator.expired {
             background-color: #dc3545;
             /* Vermelho para Expirado */
         }

         .status-text {
             font-size: 0.85rem;
             font-weight: bold;
         }

         .status-text.active {
             color: #28a745;
         }

         .status-text.blocked {
             color: #ffc107;
         }

         .status-text.expired {
             color: #dc3545;
         }

         .filter-button {
             background-color: transparent;
             border: 1px solid #dee2e6;
             color: #212529;
             border-radius: 5px;
             padding: 6px 12px;
             margin-right: 8px;
         }

         .filter-button.active {
             background-color: #0d6efd;
             color: white;
             border-color: #0d6efd;
         }

         .filter-button:hover:not(.active) {
             background-color: #e9ecef;
         }
     </style>
     <!-- Visualização de Licenças -->
     <div id="licenses-view">
         <div class="filter-bar d-flex align-items-center justify-content-between mb-4">
             <div class="row w-100">
                 <!-- Coluna Pesquisa -->
                 <div class="col-md-6 mb-2 mb-md-0">
                     <form action="{{ route('licencas.index') }}" method="GET" class="input-group">
                         <input type="text" name="search" class="form-control" id="campoBusca"
                             placeholder="Pesquisar pelo nif, nome da empresa, proprietario..."
                             value="{{ request('search') }}">

                         <!-- Preserva os outros filtros -->
                         @foreach (['tipo', 'sort'] as $param)
                             @if (request($param))
                                 <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                             @endif
                         @endforeach
                         <button class="btn btn-outline-secondary" type="submit">
                             <i class="fas fa-search"></i>
                         </button>
                     </form>
                 </div>


                 <!-- Coluna Filtros -->
                 <div class="col-md-4 mb-2 mb-md-0 d-flex">
                     <!-- Filtro Tipo de Licença -->
                     <div class="dropdown  me-2">
                         <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                             Tipo de Licença
                         </button>
                         <ul class="dropdown-menu">
                             <li>
                                 <a class="dropdown-item filter-button active" href="?tipo=" data-filter="all">
                                     <i class="fas fa-list me-1"></i> Todas
                                 </a>
                             </li>
                             <li>
                                 <a class="dropdown-item filter-button" href="?tipo=Desktop" data-filter="desktop">
                                     <i class="fas fa-desktop me-1"></i> Desktop
                                 </a>
                             </li>
                             <li>
                                 <a class="dropdown-item filter-button" href="?tipo=Web" data-filter="web">
                                     <i class="fas fa-globe me-1"></i> Web
                                 </a>
                             </li>
                         </ul>
                     </div>
                     <!-- Filtro Data -->
                     <div class="dropdown me-2">
                         <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                             Data
                         </button>
                         <ul class="dropdown-menu">
                             <li>
                                 <a class="dropdown-item"
                                     href="{{ route('licencas.index', array_merge(request()->query(), ['sort' => 'recentes'])) }}">
                                     Mais recentes
                                 </a>
                             </li>
                             <li>
                                 <a class="dropdown-item"
                                     href="{{ route('licencas.index', array_merge(request()->query(), ['sort' => 'antigas'])) }}">
                                     Mais antigas
                                 </a>
                             </li>
                         </ul>
                     </div>

                     <!-- Filtro Status -->
                     <div class="dropdown">
                         <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                             Status
                         </button>
                         <ul class="dropdown-menu">
                             <li>
                                 <a class="dropdown-item filter-button active" href="#" data-filter="all">
                                     <i class="fas fa-list me-1"></i> Todos
                                 </a>
                             </li>
                             <li>
                                 <a class="dropdown-item filter-button" href="#" data-filter="active">
                                     <i class="fas fa-check-circle me-1"></i> Activos
                                 </a>
                             </li>
                             <li>
                                 <a class="dropdown-item filter-button" href="#" data-filter="blocked">
                                     <i class="fas fa-ban me-1"></i> Bloqueados
                                 </a>
                             </li>
                             <li>
                                 <a class="dropdown-item filter-button" href="#" data-filter="expired">
                                     <i class="fas fa-times-circle me-1"></i> Expirados
                                 </a>
                             </li>
                             <li>
                                 <a class="dropdown-item filter-button" href="#" data-filter="ending-soon">
                                     <i class="fas fa-clock me-1"></i> Quase a Terminar
                                 </a>
                             </li>
                         </ul>
                     </div>

                     <!-- Loader centralizado -->
                     <div id="loader" class="loader-overlay" style="display: none;">
                         <div class="spinner"></div>
                     </div>
                 </div>

                 <!-- Coluna Botão Nova Licença -->
                 <div class="col-md-2 text-md-end">
                     <a href="{{ route('licencas.create') }}" class="btn btn-primary w-100 w-md-auto">
                         <i class="fas fa-plus-circle me-1"></i> Nova
                     </a>
                 </div>
             </div>
         </div>

         <div class="row" id="license-container">
             <!-- Adicionar este bloco após os alerts de notificação, antes do conteúdo principal da página -->
             @if (session('error'))
                 <div class="col-12">
                     <div class="alert alert-danger alert-dismissible fade show" role="alert">
                         {{ session('error') }}
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                 </div>
             @endif

             @if (session('warning'))
                 <div class="col-12">
                     <div class="alert alert-warning alert-dismissible fade show" role="alert">
                         {!! session('warning') !!}
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                 </div>
             @endif

             @if (session('success'))
                 <div class="col-12">
                     <div class="alert alert-success alert-dismissible fade show" role="alert">
                         {{ session('success') }}
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                 </div>
             @endif
             @if ($licencas->isEmpty())
                 <div class="col-12">
                     <div class="alert alert-info text-center">
                         <i class="fas fa-info-circle fa-2x mb-3"></i>
                         <h5>Nenhuma licença encontrada</h5>
                         <p>Não existem licenças disponíveis com os filtros selecionados.</p>
                     </div>
                 </div>
             @else
                 @foreach ($licencas as $idx => $licenca)
                                 @php
                    // Determinar o status da licença baseado no campo 'status' ou calculando com as datas
                    $dataAtual = new DateTime();
                    $dataExpiracao = new DateTime($licenca->data_renovacao);
                    $diasRestantes = $dataAtual->diff($dataExpiracao)->days;

                    // Verificar se está expirada
                    $isExpirada = $dataAtual > $dataExpiracao || $licenca->estado == 'Expirada';

                    // Verificar se está bloqueada (supondo que tenha um campo status)
                    $isBloqueada = $licenca->estado == 'Bloqueado' ? true : false;

                    // Status para exibição
                    $statusClass = $isExpirada ? 'expired' : ($isBloqueada ? 'blocked' : 'active');
                    $statusText = $isExpirada ? 'Expirado' : ($isBloqueada ? 'Bloqueado' : 'Activo');

                    // Tempo restante para exibição
                    $tempoRestante = $isExpirada ? '0' : $diasRestantes;
                                 @endphp

                                 <div class="col-md-6 mb-4 license-item {{ $statusClass }}">
                                     <div class="license-card {{ $statusClass }}">
                                         <div class="d-flex justify-content-between mb-2">
                                             <h6 class="mb-0">Tempo Restante: {{ $tempoRestante }} dias</h6>
                                             <div class="d-flex align-items-center">
                                                 <span class="status-indicator {{ $statusClass }}"></span>
                                                 <span class="status-text {{ $statusClass }}">{{ $statusText }}</span>
                                             </div>
                                         </div>
                                         <div class="text-small">
                                             <p class="mb-1"><strong>ID da Licença:</strong> {{ $licenca->id }}</p>
                                             <p class="mb-1"><strong>Número da Licença:</strong> {{ $idx + 1 +$iteration }}</p>
                                             <p class="mb-1">
                                                 <strong>Tipo de Licença:</strong>
                                                 @if ($licenca->tipo_licenca === 'Desktop')
                                                     <span class="badge bg-primary">Desktop</span>
                                                 @elseif($licenca->tipo_licenca === 'Web')
                                                     <span class="badge bg-success">Web</span>
                                                 @else
                                                     <span class="badge bg-secondary">{{ $licenca->tipo_licenca }}</span>
                                                 @endif
                                             </p>
                                             <p class="mb-1"><strong>Nome da Empresa:</strong> {{ $licenca->company->nome }}</p>
                                             <p class="mb-1"><strong>Nome do Proprietário:</strong>
                                                 {{ $licenca->company->nome_proprietario }}
                                             </p>
                                             <p class="mb-1"><strong>Tipo de Negócio:</strong>
                                                 {{ $licenca->company->tipo_de_negocio }}</p>
                                             <p class="mb-1"><strong>NIF do cliente:</strong> {{ $licenca->company->nif }}</p>
                                             <p class="mb-1"><strong>E-mail:</strong> {{ $licenca->company->email ?? 'N/A' }}</p>
                                             <p class="mb-1"><strong>Telefone da Empresa:</strong>
                                                 {{ $licenca->company->contacto ?? 'N/A' }}</p>
                                             <p class="mb-1"><strong>Telefone do
                                                     Proprietário:</strong>{{ $licenca->company->numero_proprietario ?? 'N/A' }}</p>
                                             <p class="mb-1"><strong>Código:</strong> {{ $licenca->cod_empresa }}</p>
                                             <p class="mb-1"><strong>Província:</strong> {{ $licenca->company->provincia ?? 'N/A' }}
                                             </p>
                                             <p class="mb-1"><strong>Módulo:</strong> {{ $licenca->modulo }}</p>
                                             <p class="mb-1"><strong>Data de Emissão:</strong>
                                                 {{ date('d-m-Y H:i:s', strtotime($licenca->data_activacao)) }}</p>
                                             <p class="mb-1"><strong>Data de Expiração:</strong>
                                                 {{ date('d-m-Y H:i:s', strtotime($licenca->data_renovacao)) }}</p>
                                             <p class="mb-1"><strong>Data de Atualização:</strong>
                                                 {{ date('d-m-Y H:i:s', strtotime($licenca->updated_at)) }}</p>
                                             <p class="mb-1"><strong>Dispositivo:</strong> {{ $licenca->PC_nome }}</p>
                                             <p class="mb-1"><strong>Sistema:</strong> {{ $licenca->sistema_operativo }}</p>

                                             <p class="mb-1"><strong>Parceiro:</strong>
                                                 {{ $licenca->partner->company_name ?? 'Sem Parceiro' }}
                                             </p>
                                         </div>

                                         <div class="mt-3">
                                             <a href="{{ route('licencas.show', $licenca->id) }}" class="btn btn-sm btn-primary">
                                                 <i class="fas fa-eye me-1"></i> Ver
                                             </a>

                                             @if (!$isExpirada)
                                                 @if (auth()->user()->level != 1)
                                                     @if ($isBloqueada)
                                                         <a href="{{ route('licencas.toggle-status', $licenca->id) }}"
                                                             class="btn btn-sm btn-success">
                                                             <i class="fas fa-unlock me-1"></i> Desbloquear
                                                         </a>
                                                     @else
                                                         <a href="{{ route('licencas.toggle-status', $licenca->id) }}"
                                                             class="btn btn-sm btn-warning">
                                                             <i class="fas fa-ban me-1"></i> Bloquear
                                                         </a>
                                                     @endif
                                                 @endif

                                                 <a href="{{ route('licencas.extend', $licenca->id) }}" class="btn btn-sm btn-info">
                                                     <i class="fas fa-calendar-plus me-1"></i> Estender
                                                 </a>
                                                 <a href="{{ route('licencas.edit-empresa', $licenca->company->id) }}"
                                                     class="btn btn-sm btn-info">
                                                     <i class="fas fa-building me-1"></i> Empresa
                                                 </a>
                                             @else
                                                 <a href="{{ route('licencas.renew', $licenca->id) }}"
                                                     class="btn btn-success btn-sm">
                                                     <i class="fas fa-sync me-2"></i> Renovar Licença
                                                 </a>
                                             @endif
                                         </div>
                                     </div>
                                 </div>
                 @endforeach
             @endif
         </div>
         <div class="d-flex justify-content-center">
             {{ $licencas->links() }}
         </div>
     </div>

     <!-- Modal de busca de licença -->
     <div class="modal fade" id="searchLicenseModal" tabindex="-1" aria-labelledby="searchLicenseModalLabel"
         aria-hidden="true">
         <div class="modal-dialog">
             <div class="modal-content">
                 <div class="modal-header">
                     <h5 class="modal-title" id="searchLicenseModalLabel">Buscar Licença</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body">
                     <form action="{{ route('licencas.search') }}" method="GET">
                         <div class="mb-3">
                             <label for="search_type" class="form-label">Buscar por:</label>
                             <select class="form-select" id="search_type" name="search_type">
                                 <option value="id">ID da Licença</option>
                                 <option value="nome">Nome do Cliente</option>
                                 <option value="nif">NIF</option>
                                 <option value="email">E-mail</option>
                             </select>
                         </div>
                         <div class="mb-3">
                             <label for="search_value" class="form-label">Valor:</label>
                             <input type="text" class="form-control" id="search_value" name="search_value" required>
                         </div>
                         <button type="submit" class="btn btn-primary w-100">Buscar</button>
                     </form>
                 </div>
             </div>
         </div>
     </div>
 @endsection

 @section('scripts')
     <script>
         // Inicialização
         document.addEventListener('DOMContentLoaded', function() {
             // Inicializar tooltips
             const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
             if (tooltipTriggerList.length > 0) {
                 const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(
                     tooltipTriggerEl));
             }

             // Código para os botões de filtro
             const filterButtons = document.querySelectorAll('.filter-button');
             const licenseItems = document.querySelectorAll('.license-item');

             filterButtons.forEach(button => {
                 button.addEventListener('click', function() {
                     // Atualizar estado dos botões
                     filterButtons.forEach(btn => btn.classList.remove('active'));
                     this.classList.add('active');

                     // Aplicar filtro
                     const filter = this.getAttribute('data-filter');

                     licenseItems.forEach(item => {
                         if (filter === 'all') {
                             item.style.display = 'block';
                         } else if (filter === 'ending-soon') {
                             // Mostrar licenças activas com menos de 7 dias restantes
                             const isActive = item.classList.contains('active');
                             const tempoText = item.querySelector('h6').textContent;
                             const diasRestantes = parseInt(tempoText.match(/\d+/)[0]);

                             if (isActive && diasRestantes > 0 && diasRestantes <= 7) {
                                 item.style.display = 'block';
                             } else {
                                 item.style.display = 'none';
                             }
                         } else {
                             if (item.classList.contains(filter)) {
                                 item.style.display = 'block';
                             } else {
                                 item.style.display = 'none';
                             }
                         }
                     });
                 });
             });
         });
     </script>

     <script>
         // Função AJAX padrão reutilizável
         function ajaxRequest(url, method = 'GET', data = {}, onSuccess = null, onError = null, beforeSend = null) {
             $.ajax({
                 url: url,
                 method: method,
                 data: data,
                 dataType: 'json',

                 // Adiciona o CSRF token automaticamente (Laravel)
                 headers: {
                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                 },

                 beforeSend: function() {
                     $('#loader').fadeIn(200);
                 },

                 success: function(response) {
                     if (onSuccess) onSuccess(response);
                     else console.log('Sucesso:', response);
                 },

                 error: function(xhr, status, error) {
                     if (onError) onError(xhr, status, error);
                     else {
                         console.error('Erro AJAX:', xhr.responseText);
                         alert('Ocorreu um erro na requisição.');
                     }
                 },
                 complete: function() {
                     $('#loader').fadeOut(200);
                 }
             });
         }

         $(document).ready(function() {
             const rotaBusca = "{{ route('licencas.search') }}";
             // Função que faz a busca e atualiza a tabela
             function buscarLicencas(search = '') {
                 ajaxRequest(
                     rotaBusca,
                     'POST', {
                         search: search
                     },
                     function(res) {
                         $('#license-container').html(res.html);
                     },
                     function(xhr) {
                         console.error('Erro:', xhr);
                     },
                 );
             }

             // Buscar quando digitar no campo
             $('#campoBusca').on('keyup', function() {
                 const termo = $(this).val();
                 buscarLicencas(termo);
             });

             // Buscar também ao clicar no campo (útil quando vazio)
             $('#campoBusca').on('click', function() {
                 const termo = $(this).val();
                 //buscarLicencas(termo);
             });

             // Impede envio tradicional do form
             $('#meuFormulario').on('submit', function(e) {
                 e.preventDefault();
                 const termo = $('#campoBusca').val();
                 buscarLicencas(termo);
             });

             // Busca inicial ao carregar a página
             //buscarLicencas();
         });
     </script>
 @endsection
