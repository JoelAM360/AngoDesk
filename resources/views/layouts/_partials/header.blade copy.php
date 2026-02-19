<div class="header">
    <!-- Primeira linha com logo e ações -->
    <div class="row w-100 align-items-center">
        <div class="col-lg-2 col-md-3 col-sm-6 col-6 d-flex align-items-center">
            <!-- Menu toggle para mobile -->
            <button id="menuToggle" class="menu-toggle btn btn-link me-2 d-inline-block d-lg-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <div class="col-lg-5 col-md-4 d-none d-md-block">
            <div class="w-100" style="margin-left: 20px;">
                <form action="{{ route('licencas.empresas') }}" method="GET" class="d-flex">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por nome, NIF ou e-mail..." name="search"
                            value="{{ $search ?? '' }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search me-1"></i> Buscar
                        </button>
                    </div>
                </form>
            </div>
            
        </div>

        <div class="col-lg-5 col-md-5 col-sm-6 col-6 d-flex align-items-center justify-content-end">
            <button class="btn btn-link" id="themeToggle">
                <i class="fas fa-sun"></i>
            </button>

            <!-- Notificações -->
            <div class="position-relative ms-2">
                <button class="btn btn-link" id="notificationBtn" onclick="abrirNotificacao()">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>
                <div class="notification-menu" id="notificationMenu">
                    <div class="p-2 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Notificações</h6>
                        <button class="btn btn-sm p-0 close-notification" type="button">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="notification-item">
                        <strong>Nova licença</strong>
                        <p class="mb-0 small">TechSoft Angola adquiriu nova licença</p>
                    </div>
                    <div class="notification-item">
                        <strong>Atualização do sistema</strong>
                        <p class="mb-0 small">Nova versão disponível</p>
                    </div>
                    <div class="notification-item">
                        <strong>Alerta de segurança</strong>
                        <p class="mb-0 small">Tentativa de acesso detectada</p>
                    </div>
                    <div class="p-2 border-top">
                        <a href="#" class="text-decoration-none small d-block text-center">Ver todas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barra de pesquisa para mobile (aparece apenas em telas pequenas) -->
    <div class="row w-100 d-md-none mt-2">
        <div class="col-12">
            <div class="search-container w-100">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Pesquisar...">
            </div>
        </div>
    </div>
</div>

<!-- Script para funcionalidade das notificações -->
<script>

    // Toggle menu de notificações
    function abrirNotificacao() {
        event.preventDefault();
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationMenu = document.getElementById('notificationMenu');

        notificationMenu.classList.toggle('show');
        // Ajustar posição em telas pequenas
        if (window.innerWidth < 576) {
            const btnRect = notificationBtn.getBoundingClientRect();
            notificationMenu.style.right = window.innerWidth - (btnRect.left + btnRect.width) + 'px';
        }

    }

    document.addEventListener('DOMContentLoaded', function () {
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationMenu = document.getElementById('notificationMenu');
        const closeNotification = document.querySelector('.close-notification');

        // Fechar notificações ao clicar no X
        if (closeNotification) {
            closeNotification.addEventListener('click', function () {
                notificationMenu.classList.remove('show');
            });
        }

        // Fechar ao clicar fora
        document.addEventListener('click', function (e) {
            if (notificationMenu && notificationBtn &&
                !notificationMenu.contains(e.target) &&
                !notificationBtn.contains(e.target)) {
                notificationMenu.classList.remove('show');
            }
        });

        // Ajustar ao redimensionar
        window.addEventListener('resize', function () {
            if (notificationMenu.classList.contains('show')) {
                notificationMenu.classList.remove('show');
            }
        });
    });
</script>