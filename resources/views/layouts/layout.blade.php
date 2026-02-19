<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Básico -->
    <title>@yield('title') | ANGODESK - Emissão de Licenças</title>
    <meta name="description" content="Sistema especializado para emissão de licenças e gestão administrativa. Rápido, seguro e credível.">
    <meta name="keywords" content="emissão de licença, sistema de licenciamento, angodesk, gestão administrativa, licença Angola">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Segurança -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

    <!-- Open Graph (para redes sociais) -->
    <meta property="og:title" content="ANGODESK - Emissão de Licenças">
    <meta property="og:description" content="Sistema oficial para emissão de licenças.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('img/logo.png') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

    <!-- CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css" rel="stylesheet">
    
    <!-- Google Fonts com melhor desempenho -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS local -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('style_new')
    @livewireStyles
</head>


<body>
   
    @include('layouts._partials.sidebar')

    @include('layouts._partials.header')


    <div class="main-content">
        <div style="margin-top: 100px;">
            @yield('style_sidebar')
            @yield('content')
        </div>
    </div>

    @livewireScripts


    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <!-- Bootstrap-Select JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>



    <script src="{{ asset('js/app2.js')}}"></script>
    <script>
        // Configurações do Toastr
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000"
        };

        // Inicialização
        document.addEventListener('DOMContentLoaded', () => {
            // Inicializar tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Inicialização de funções específicas da página
            if (typeof populateTable === 'function') populateTable();
            if (typeof createModulesChart === 'function') createModulesChart();
            if (typeof createLocationChart === 'function') createLocationChart();
            if (typeof updateCounts === 'function') updateCounts();

            // Toggle tema claro/escuro
            const darkModeToggle = document.querySelector('.dark-mode-toggle');
            if (darkModeToggle) {
                darkModeToggle.addEventListener('click', () => {
                    document.body.classList.toggle('dark-mode');
                    const isDarkMode = document.body.classList.contains('dark-mode');

                    // Salvar preferência no localStorage
                    localStorage.setItem('darkMode', isDarkMode);

                    // Atualizar ícone
                    const icon = darkModeToggle.querySelector('i');
                    if (isDarkMode) {
                        icon.classList.remove('fa-moon');
                        icon.classList.add('fa-sun');
                    } else {
                        icon.classList.remove('fa-sun');
                        icon.classList.add('fa-moon');
                    }
                });
            }

            // Verificar se o modo escuro estava ativado anteriormente
            if (localStorage.getItem('darkMode') === 'true') {
                document.body.classList.add('dark-mode');
                if (darkModeToggle) {
                    const icon = darkModeToggle.querySelector('i');
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
            }

            // Responsividade para dispositivos móveis
            const menuToggle = document.getElementById('menuToggle');
            const closeSidebar = document.getElementById('closeSidebar');
            const sidebar = document.querySelector('.sidebar');

            if (menuToggle) {
                menuToggle.addEventListener('click', () => {
                    sidebar.classList.add('show');
                });
            }

            if (closeSidebar) {
                closeSidebar.addEventListener('click', () => {
                    sidebar.classList.remove('show');
                });
            }

            // Fechar sidebar ao clicar em qualquer link (mobile)
            //const navLinks = document.querySelectorAll('.sidebar .nav-item');
            const navLinks = document.querySelectorAll('.sidebar .nav-item .nav-link');

            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 768 && !link.classList.contains('dropdown-toggle')) {
                        sidebar.classList.remove('show');
                    }
                });
            });
        });

        // Atualizações dinâmicas
        function updateCounts() {
            const licencasCount = document.getElementById('licencas-count');
            const usuariosCount = document.getElementById('usuarios-count');

            if (!licencasCount || !usuariosCount) return;

            // Simulando atualizações em tempo real
            setInterval(() => {
                licencasCount.textContent = Math.floor(Math.random() * 50) + 250;
                usuariosCount.textContent = Math.floor(Math.random() * 30) + 140;
            }, 5000);
        }
       </script>

    @yield('scripts')
   
</body>

</html>