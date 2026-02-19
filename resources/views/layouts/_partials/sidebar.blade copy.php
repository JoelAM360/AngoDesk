<!-- Sidebar -->
<style>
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

    /* Melhorias para responsividade da sidebar */
    .sidebar {
        width: 260px;
        background-color: var(--bg-white);
        min-height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        box-shadow: var(--box-shadow);
        z-index: 1200;
        transition: transform 0.3s ease;
        overflow-y: auto;
    }

    /* Botão de fechar para mobile */
    .close-sidebar {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 24px;
        color: var(--text-primary);
        background: transparent;
        border: none;
        cursor: pointer;
        display: none;
        z-index: 1210;
    }

    /* Overlay para quando sidebar está ativa em mobile */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1150;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .sidebar-overlay.active {
        display: block;
        opacity: 1;
    }

    /* Media queries para responsividade */
    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
            width: 280px;
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .close-sidebar {
            display: block;
        }
    }

    @media (max-width: 576px) {
        .sidebar {
            width: 85%;
        }
    }

    /* Dark mode para sidebar */
    body.dark-mode .sidebar {
        background-color: var(--dark-card);
        color: var(--dark-text);
    }

    body.dark-mode .close-sidebar {
        color: var(--dark-text);
    }
</style>

<div class="sidebar">
    <div class="logo">
        <h4 class="text-primary m-0">ANGOMANAGE</h4>
    </div>
    <!-- Botão de fechar para mobile -->
    <button id="closeSidebar" class="close-sidebar">
        <i class="fas fa-times"></i>
    </button>

    <div class="text-center mb-2" style="margin-top: 40px">
        <div class="logo-circle mx-auto">
            <span>{{strtoupper(substr(auth()->user()->name, 0, 1))}}</span>
        </div>
        <h6 class="mb-0">{{auth()->user()->name}}</h6>
        <form action="{{route('logout')}}" method="POST">
            @csrf
            <button id="btn" style="display: none;" type="submit">Sair</button>
        </form>
        <a href="#" onclick="document.getElementById('btn').click()">Sair</a>
    </div>

    <div class="nav-items">
        <a class="nav-item nav-link active" href="{{ route('dashboard')}}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        @if (Auth::user()->level != 2 && Auth::user()->level != 1)
            <a class="nav-item navbarDropdownPessoa" href="#" id="navbarDropdownPessoa" role="button"
                data-bs-toggle="collapse" data-bs-target="#pessoaDropdown" aria-expanded="false"
                aria-controls="pessoaDropdown">
                <i class="fas fa-users"></i> Pessoas <i class="fas fa-chevron-down float-end mt-1"></i>
            </a>

            <div class="collapse" id="pessoaDropdown">
                <div>
                    @if(Auth::user()->hasPermission('view users'))
                        <a class="nav-item nav-link" href="{{ route('users.index')}}">
                            <i class="fas fa-user"></i> Usuários
                        </a>
                    @endif

                    <a class="nav-item nav-link" href="{{ route('partners.index')}}">
                        <i class="fas fa-handshake"></i> Parceiros
                    </a>

                </div>
            </div>
        @endif
        @if (Auth::user()->level == 1)
            <a class="nav-item nav-link" href="{{ route('technicians.index') }}">
                <i class="fas fa-user"></i> Técnico
            </a>
        @endif

        @if (Auth::user()->level == 3 || Auth::user()->level == 4)
            <a class="nav-item navbarDropdownPessoa" href="#" id="navbarDropdownParceiros" role="button"
                data-bs-toggle="collapse" data-bs-target="#parceirosDropdown" aria-expanded="false"
                aria-controls="parceirosDropdown">
                <i class="fas fa-handshake"></i> Parceria <i class="fas fa-chevron-down float-end mt-1"></i>
            </a>

            <div class="collapse" id="parceirosDropdown">
                <div>
                    <a class="nav-item nav-link" href="{{ route('licencas.empresas')}}">
                        <i class="fas fa-home"></i>Gestão Parceira
                    </a>
                    <a class="nav-item nav-link" href="{{ route('reports.indexPartner') }}">
                        <i class="fas fa-chart-bar me-2"></i> Relatórios dos Parceiros
                    </a>
                    <a class="nav-item nav-link" href="{{ route('reports.usage') }}">
                        <i class="fas fa-chart-bar me-2"></i> Relatórios de Uso
                    </a>

                </div>
            </div>
        @endif
        <a class="nav-item navbarDropdownPessoa" href="#" id="navbarDropdownLicencas" role="button"
            data-bs-toggle="collapse" data-bs-target="#licencasDropdown" aria-expanded="false"
            aria-controls="licencasDropdown">
            <i class="fas fa-key"></i> Licenças <i class="fas fa-chevron-down float-end mt-1"></i>
        </a>

        <div class="collapse" id="licencasDropdown">
            <div>
                <a class="nav-item nav-link" href="{{ route('empresas.empresa-teste')}}">
                    <i class="fas fa-home"></i>Licenças de Teste
                </a>
                <a class="nav-item nav-link" href="{{ route('licenses.index')}}">
                    <i class="fas fa-key"></i> Todas as Licenças
                </a>

            </div>
        </div>
        @if (Auth::user()->level == 3 || Auth::user()->level == 4)
            <a class="nav-item nav-link" href="{{ route('reports.index') }}">
                <i class="fas fa-chart-bar me-2"></i> Relatórios
            </a>
        @else
            <a class="nav-item nav-link" href="{{ route('reports.partners-technicians') }}">
                <i class="fas fa-chart-bar me-2"></i> Relatórios
            </a>
        @endif

        <a class="nav-item nav-link" href={{ route('profile.index')}}>
            <i class="fas fa-cog"></i> Configurações
        </a>
    </div>
</div>