@extends('layouts.layout')

@section('title', 'Termos de Uso - Contrato de Parceria')

@section('content')
    <style>
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .header-icon:hover {
            background: #f1f5f9;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            margin-top: 70px;
            padding: 40px 30px;
            min-height: calc(100vh - 70px);
        }

        .help-center-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .help-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .help-header h1 {
            font-size: 2.5rem;
            color: #1e3a5f;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .help-header p {
            font-size: 1.1rem;
            color: #64748b;
        }

        .help-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .help-card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 30px;
            transition: all 0.3s ease;
        }

        .help-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
        }

        .help-card-icon {
            width: 50px;
            height: 50px;
            background: #1e3a5f;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .help-card-icon i {
            font-size: 24px;
            color: white;
        }

        .help-card h3 {
            font-size: 1.3rem;
            color: #1e3a5f;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            margin-bottom: 20px;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
        }

        .video-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a8e 100%);
            color: white;
        }

        .video-placeholder i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .video-placeholder p {
            font-size: 1rem;
            opacity: 0.9;
            text-align: center;
            padding: 0 20px;
        }

        .help-card-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: #3b82f6;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .help-card-btn:hover {
            background: #2563eb;
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .definitions-section {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a8e 100%);
            border-radius: 16px;
            padding: 40px;
            color: white;
            text-align: center;
        }

        .definitions-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }

        .definitions-icon i {
            font-size: 28px;
            color: white;
        }

        .definitions-section h2 {
            font-size: 2rem;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .definitions-content {
            margin-bottom: 30px;
        }

        .definitions-item {
            margin-bottom: 10px;
            font-size: 1rem;
            opacity: 0.95;
        }

        .definitions-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 30px;
            background: white;
            color: #1e3a5f;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .definitions-btn:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.85);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            position: relative;
            background-color: #1e293b;
            margin: 5% auto;
            padding: 0;
            width: 90%;
            max-width: 900px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            padding: 20px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            color: white;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .close {
            color: #aaa;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            line-height: 1;
        }

        .close:hover,
        .close:focus {
            color: white;
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 0;
        }

        .modal-video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            background: #000;
        }

        .modal-video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .header {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .help-grid {
                grid-template-columns: 1fr;
            }

            .modal-content {
                width: 95%;
                margin: 10% auto;
            }

            .help-header h1 {
                font-size: 2rem;
            }
        }
    </style>

    <div class="help-center-container" style="margin-top: -70px;">
        <div class="help-header">
            <h1>Centro de Ajuda</h1>
            <p>Encontre aqui tudo o que precisa para começar a usar o AngoDesk</p>
        </div>

        <div class="help-grid">
            <!-- Card 1: Introdução -->
            <div class="help-card">
                <div class="help-card-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3>Introdução, e emissão de licença do sistema online</h3>
                <div class="video-container"
                    onclick="openModal('Introdução e emissão de licença do sistema online', 'gM22u3x6YOU')">
                    <div class="video-placeholder" style="cursor: pointer;">
                        <i class="fas fa-play-circle"></i>
                        <p>Clique aqui para assistir o vídeo</p>
                    </div>
                </div>
                <button class="help-card-btn"
                    onclick="openModal('Introdução e emissão de licença do sistema online', 'gM22u3x6YOU')">
                    <i class="fas fa-play-circle"></i> Assistir já
                </button>
            </div>

            <!-- Card 2: Emissão de licença de IA -->
            <div class="help-card">
                <div class="help-card-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h3>Emissão de licença de IA + WhatsApp</h3>
                <div class="video-container" onclick="openModal('Emissão de licença de IA + WhatsApp', 'KO3iC4-Ldbw')">
                    <div class="video-placeholder" style="cursor: pointer;">
                        <i class="fas fa-play-circle"></i>
                        <p>Clique aqui para assistir o vídeo</p>
                    </div>
                </div>
                <button class="help-card-btn" onclick="openModal('Emissão de licença de IA + WhatsApp', 'KO3iC4-Ldbw')">
                    <i class="fas fa-play-circle"></i> Assistir já
                </button>
            </div>

            <!-- Card 3: Controle de relatório -->
            <div class="help-card">
                <div class="help-card-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Controle de relatório e configurações do sistema</h3>
                <div class="video-container"
                    onclick="openModal('Controle de relatório e configurações do sistema', 't1uMRU0fvsY')">
                    <div class="video-placeholder" style="cursor: pointer;">
                        <i class="fas fa-play-circle"></i>
                        <p>Clique aqui para assistir o vídeo</p>
                    </div>
                </div>
                <button class="help-card-btn"
                    onclick="openModal('Controle de relatório e configurações do sistema', 't1uMRU0fvsY')">
                    <i class="fas fa-play-circle"></i> Assistir já
                </button>
            </div>

            <!-- Card 4: Instalação offline -->
            <div class="help-card">
                <div class="help-card-icon">
                    <i class="fas fa-download"></i>
                </div>
                <h3>Instalação e emissão de licença offline</h3>
                <div class="video-container" onclick="openModal('Instalação e emissão de licença offline', 'BdtLYQCTekg')">
                    <div class="video-placeholder" style="cursor: pointer;">
                        <i class="fas fa-play-circle"></i>
                        <p>Clique aqui para assistir o vídeo</p>
                    </div>
                </div>
                <button class="help-card-btn" onclick="openModal('Instalação e emissão de licença offline', 'BdtLYQCTekg')">
                    <i class="fas fa-play-circle"></i> Assistir já
                </button>
            </div>
        </div>

        <!-- Seção de Extras -->
        <div class="definitions-section">
            <div class="definitions-icon">
                <i class="fas fa-laptop-code"></i>
            </div>
            <h2>Extras</h2>
            <div class="definitions-content">
                <div class="definitions-item">✨ Configurações avançadas do sistema</div>
                <div class="definitions-item">🔔 Personalização de notificações e alertas</div>
                <div class="definitions-item">🎯 Gestão de licenças e renovações</div>
            </div>
            <div
                style="background: rgba(255, 255, 255, 0.15); padding: 20px; border-radius: 12px; margin: 20px 0; border-left: 4px solid #fbbf24;">
                <p style="font-size: 1.1rem; font-weight: 600; margin-bottom: 8px;">
                    <i class="fas fa-clock" style="margin-right: 8px;"></i>Em Breve
                </p>
                <p style="font-size: 0.95rem; opacity: 0.9;">
                    Estamos preparando conteúdos exclusivos para você dominar todas as funcionalidades avançadas do
                    AngoDesk. Aguarde novidades!
                </p>
            </div>
            <button class="definitions-btn" style="opacity: 0.7; cursor: not-allowed;" disabled>
                <i class="fas fa-hourglass-half"></i> Em Produção
            </button>
        </div>
    </div>

    <!-- Modal -->
    <div id="videoModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"></h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="modal-video-container">
                    <iframe id="modalVideo" src=""
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal(title, videoId) {
            const modal = document.getElementById('videoModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalVideo = document.getElementById('modalVideo');

            modalTitle.textContent = title;
            modalVideo.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('videoModal');
            const modalVideo = document.getElementById('modalVideo');

            modal.style.display = 'none';
            modalVideo.src = '';
            document.body.style.overflow = 'auto';
        }

        // Fechar modal ao clicar fora dele
        window.onclick = function(event) {
            const modal = document.getElementById('videoModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        // Fechar modal com tecla ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
@endsection