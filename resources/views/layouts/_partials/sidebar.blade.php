@section('style_sidebar')
    <style>
        .badge-level {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
        }

        .level-1 {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .level-2 {
            background-color: #c7d2fe;
            color: #3730a3;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/sidebar_v2.css')}}">
@endsection

<div class="sidebar">
    <div class="logo">
        <h4 class="text-black m-0 ms-4">ANGODESK</h4>
    </div>
    <!-- Botão de fechar para mobile -->
    <button id="closeSidebar" class="close-sidebar">
        <i class="fas fa-times"></i>
    </button>

    <div class="sidebar-user">
        <div class="logo-circle">
            <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        </div>
        <h6>{{ auth()->user()->name }}</h6>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button id="btnSair" type="submit" style="display: none;">Sair</button>
        </form>

        <a href="#" onclick="document.getElementById('btnSair').click()">Sair</a>
    </div>


    <div class="nav-items">
        <a class="nav-item nav-link text-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            href="{{ route('dashboard') }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        @if ((Auth::user()->level == 2 || Auth::user()->level == 1) && !auth()->user()->loadMissing('technician')->technician)
            <a class="nav-item nav-link text-link {{ request()->routeIs('partners.show') ? 'active' : '' }}"
                href="{{ route('partners.show', Auth::user()->partner) }}">
                <i class="fas fa-home"></i>
                Meu Perfil
            </a>
        @endif
        @if (Auth::user()->level != 2 && Auth::user()->level != 1)

            <a class="nav-item text-link navbarDropdownPessoa" href="#" id="navbarDropdownPessoa" role="button"
                data-bs-toggle="collapse" data-bs-target="#pessoaDropdown" aria-expanded="false"
                aria-controls="pessoaDropdown">
                <i class="fas fa-users"></i> Pessoas <i class="fas fa-chevron-down float-end mt-1"></i>
            </a>

            <div class="collapse" id="pessoaDropdown">
                <div>
                    @if(Auth::user()->hasPermission('view users'))
                        <a class="nav-item nav-link text-link" href="{{ route('users.index')}}">
                            <i class="fas fa-user"></i> Usuários
                        </a>
                    @endif

                    <a class="nav-item nav-link text-link" href="{{ route('partners.index')}}">
                        <i class="fas fa-handshake"></i> Parceiros
                    </a>
                    
                    @if (Auth::user()->level == 4 || Auth::user()->level == 3)
                        <a class="nav-item nav-link text-link" href="{{ route('sellers.index') }}">
                            <i class="fas fa-user-tie"></i> Vendedor
                        </a>
                    @endif

                </div>
            </div>
        @endif
        @if (Auth::user()->level == 1)
            <a class="nav-item nav-link text-link" href="{{ route('technicians.index') }}">
                <i class="fas fa-user"></i> Técnico
            </a>
        @endif
        


        @if (Auth::user()->level == 3 || Auth::user()->level == 4)
            <a class="nav-item text-link navbarDropdownPessoa" href="#" id="navbarDropdownParceiros" role="button"
                data-bs-toggle="collapse" data-bs-target="#parceirosDropdown" aria-expanded="false"
                aria-controls="parceirosDropdown">
                <i class="fas fa-handshake"></i> Parceria <i class="fas fa-chevron-down float-end mt-1"></i>
            </a>

            <div class="collapse" id="parceirosDropdown">
                <div>
                    <a class="nav-item nav-link text-link" href="{{ route('indexParceria') }}">
                        <i class="fas fa-home"></i>Gestão Parceira
                    </a>
                    <a class="nav-item nav-link text-link" href="{{ route('reports.indexPartner') }}">
                        <i class="fas fa-chart-bar me-2"></i> Relatórios dos Parceiros
                    </a>
                    <a class="nav-item nav-link text-link" href="{{ route('reports.usage') }}">
                        <i class="fas fa-chart-bar me-2"></i> Relatórios de Uso
                    </a>
                    <a class="nav-item nav-link text-link" href="{{ route('proveniencias.index') }}">
                        <i class="fas fa-route"></i> Proveniências
                    </a>
                </div>
            </div>
        @endif

        <!-- Menu de Saldo para Parceiros (Nível 1 e 2) -->
        @if (Auth::user()->level == 1 || Auth::user()->level == 2)
            @if(Auth::user()->partner)
                <a class="nav-item nav-link text-link {{ request()->routeIs('partner.balance.dashboard') ? 'active' : '' }}"
                    href="{{ route('partner.balance.dashboard', Auth::user()->partner) }}">
                    <i class="fas fa-wallet"></i> Meu Saldo
                </a>
            @endif
        @endif


        <!-- Menu de Saldo para Administradores (Nível 4) -->
        @if (Auth::user()->level == 4)
            <a class="nav-item text-link navbarDropdownPessoa" href="#" id="navbarDropdownSaldo" role="button"
                data-bs-toggle="collapse" data-bs-target="#saldoDropdown"
                aria-expanded="{{ request()->routeIs('admin.balance.*') ? 'true' : 'false' }}"
                aria-controls="saldoDropdown">
                <i class="fas fa-wallet"></i> Gestão de Saldo <i class="fas fa-chevron-down float-end mt-1"></i>
            </a>

            <div class="collapse {{ request()->routeIs('admin.balance.*') ? 'show' : '' }}" id="saldoDropdown">
                <div>
                    <a class="nav-item nav-link text-link {{ request()->routeIs('admin.balance.pending-recharges') ? 'active' : '' }}"
                        href="{{ route('admin.balance.pending-recharges') }}">
                        <i class="fas fa-clock"></i> Recargas Pendentes
                    </a>

                </div>
            </div>
        @endif

        <a class="nav-item text-link text-link navbarDropdownPessoa {{ request()->routeIs('empresas.empresa-teste', 'licenses.index', 'license-ai.index') ? 'active' : '' }}"
            href="#" id="navbarDropdownLicencas" role="button" data-bs-toggle="collapse"
            data-bs-target="#licencasDropdown" aria-controls="licencasDropdown">
            <i class="fas fa-key"></i> Licenças
            <i class="fas fa-chevron-down float-end mt-1"></i>
        </a>

        <div class="collapse" id="licencasDropdown">
            <div class="nav flex-column">
                <a class="nav-item nav-link text-link {{ request()->routeIs('empresas.empresa-teste') ? 'active' : '' }}"
                    href="{{ route('empresas.empresa-teste') }}">
                    <i class="fas fa-vial"></i> Licenças de Teste
                </a>

                <a class="nav-item nav-link text-link {{ request()->routeIs('licenses.index') ? 'active' : '' }}"
                    href="{{ route('licenses.index') }}">
                    <i class="fas fa-desktop"></i> Licenças do Sistema
                </a>

                <a class="nav-item nav-link text-link {{ request()->routeIs('license-ai.index') ? 'active' : '' }}"
                    href="{{ route('license-ai.index') }}">
                    <i class="fas fa-robot"></i> Licenças da IA
                </a>

                <a class="nav-item nav-link text-link {{ request()->routeIs('licencas.table-prices') ? 'active' : '' }}"
                    href="{{ route('licencas.table-prices') }}">
                    <i class="fas fa-tags"></i> Tabela de Preços
                </a>
            </div>

        </div>
        @if (Auth::user()->level == 3 || Auth::user()->level == 4)
            <a class="nav-item nav-link text-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                href="{{ route('reports.index') }}">
                <i class="fas fa-chart-bar me-2"></i> Relatórios
            </a>

            <a class="nav-item nav-link text-link d-none" href="lista-de-indicacoes">
                <i class="fas fa-clock"></i> Validar Indicações
            </a>
        @else
            <a class="nav-item nav-link text-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                href="{{ route('reports.partners-technicians') }}">
                <i class="fas fa-chart-bar me-2"></i> Relatórios
            </a>

            <a class="nav-item nav-link text-link d-none" href="lista-de-indicacoes">
                <i class="fas fa-clock"></i> Minhas Indicações
            </a>
        @endif

        <a class="nav-item nav-link text-link {{ request()->routeIs('profile.index') ? 'active' : '' }}"
            href="{{ route('profile.index') }}">
            <i class="fas fa-cog"></i> Configurações
        </a>
        
        <a class="nav-item nav-link text-link"
            href="{{ route('ajuda') }}">
            <i class="fas fa-question-circle"></i> Ajuda
        </a>
    </div>
</div>