<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANGODESK - Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url("{{asset('img/fundo.png')}}");
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .main-container {
            display: flex;
            width: 100%;
            max-width: 800px;
            background: #ffffff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .login-section {
            width: 50%;
            background: #89CFF0;
            padding: 40px;
            color: white;
        }

        .brand-section {
            width: 50%;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-form h2 {
            font-size: 24px;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-control {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: white;
            margin-bottom: 20px;
        }

        .form-control:focus {
            background: transparent;
            color: white;
            border-color: white;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .btn-entrar {
            background: white;
            color: #89CFF0;
            border: none;
            padding: 8px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            width: auto;
            display: block;
            margin: 0 auto;
        }

        .btn-entrar:hover {
            background: #f0f0f0;
            color: #70A5C2;
        }

        .brand-icon {
            margin-bottom: 20px;
            width: 80px;
            height: 80px;
        }

        .brand-icon svg {
            width: 100%;
            height: 100%;
        }

        .brand-name {
            font-size: 28px;
            color: #333333;
            font-weight: bold;
        }

        .form-label {
            text-transform: uppercase;
            font-size: 14px;
            margin-bottom: 5px;
        }

        /* Responsividade para o formulário de login */
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column-reverse;
                max-width: 400px;
                height: auto;
            }

            .login-section,
            .brand-section {
                width: 100%;
                padding: 30px;
            }

            .login-section {
                border-radius: 0 0 10px 10px;
            }

            .brand-section {
                border-radius: 10px 10px 0 0;
                padding-bottom: 20px;
            }

            .brand-name {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {


            .login-section,
            .brand-section {
                padding: 25px 20px;
            }

            .brand-icon {
                width: 60px;
                height: 60px;
                margin-bottom: 15px;
            }

            .form-label {
                font-size: 12px;
            }

            .login-form h2 {
                font-size: 20px;
                margin-bottom: 20px;
            }
        }

        /* Estilos para mensagens de erro */
        .error-message {
            color: #FFD700;
            font-size: 12px;
            margin-top: -15px;
            margin-bottom: 10px;
        }

        /* Estilo para o spinner de carregamento */
        .spinner-border {
            width: 1rem;
            height: 1rem;
            border-width: 2px;
        }

        /* Mensagens de notificação */
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px;
            border-radius: 5px;
            z-index: 1000;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        @yield('content')
        <div class="brand-section">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="80" height="80">
                <rect x="20" y="20" width="60" height="45" fill="none" stroke="#808080" stroke-width="3" />
                <circle cx="50" cy="42.5" r="15" fill="none" stroke="#808080" stroke-width="3" />
                <circle cx="50" cy="42.5" r="3" fill="#808080" />
                <path d="M50 27.5 L50 32.5 M50 52.5 L50 57.5 M35 42.5 L40 42.5 M60 42.5 L65 42.5" stroke="#808080"
                    stroke-width="2" />
                <rect x="30" y="65" width="40" height="3" fill="#808080" />
            </svg>
            <div class="brand-name">ANGODESK</div>
        </div>
    </div>
    <script>
        // Função para validar email
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Função para mostrar mensagem de erro
        function showError(input, message) {
            const formGroup = input.parentElement;
            const errorDiv = formGroup.querySelector('.error-message') || document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.style.color = '#FFD700';
            errorDiv.style.fontSize = '12px';
            errorDiv.style.marginTop = '-15px';
            errorDiv.style.marginBottom = '10px';
            errorDiv.textContent = message;

            if (!formGroup.querySelector('.error-message')) {
                formGroup.appendChild(errorDiv);
            }

            input.style.borderColor = '#FFD700';
        }

        // Função para limpar erro
        function clearError(input) {
            const formGroup = input.parentElement;
            const errorDiv = formGroup.querySelector('.error-message');
            if (errorDiv) {
                formGroup.removeChild(errorDiv);
            }
            input.style.borderColor = 'rgba(255,255,255,0.5)';
        }

        // Função para mostrar loader
        function showLoader() {
            const button = document.querySelector('.btn-entrar');
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Entrando...';
            button.disabled = true;
        }

        // Função para esconder loader
        function hideLoader() {
            const button = document.querySelector('.btn-entrar');
            button.innerHTML = 'ENTRAR';
            button.disabled = false;
        }

        // Simulação de autenticação
        function authenticate(email, senha) {
            return new Promise((resolve, reject) => {
                setTimeout(() => {
                    // Simula credenciais válidas (você deve substituir por sua própria lógica de autenticação)
                    if (email === 'admin@admin.com' && senha === 'admin123') {
                        resolve({ success: true });
                    } else {
                        reject(new Error('Credenciais inválidas'));
                    }
                }, 1500); // Simula delay de rede
            });
        }

        // Adiciona validação em tempo real para o email
        document.getElementById('email').addEventListener('input', function () {
            if (this.value.length > 0) {
                if (!isValidEmail(this.value)) {
                    showError(this, 'Por favor, insira um email válido');
                } else {
                    clearError(this);
                }
            } else {
                clearError(this);
            }
        });

        // Adiciona validação em tempo real para a senha
        document.getElementById('senha').addEventListener('input', function () {
            if (this.value.length > 0 && this.value.length < 6) {
                showError(this, 'A senha deve ter pelo menos 6 caracteres');
            } else {
                clearError(this);
            }
        });

        // Handler do formulário
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const senha = document.getElementById('senha').value;
            let hasError = false;

            // Validações
            if (!email) {
                showError(document.getElementById('email'), 'O email é obrigatório');
                hasError = true;
            } else if (!isValidEmail(email)) {
                showError(document.getElementById('email'), 'Por favor, insira um email válido');
                hasError = true;
            }

            if (!senha) {
                showError(document.getElementById('senha'), 'A senha é obrigatória');
                hasError = true;
            } else if (senha.length < 6) {
                showError(document.getElementById('senha'), 'A senha deve ter pelo menos 6 caracteres');
                hasError = true;
            }

            if (hasError) return;

            // Tenta fazer login
            try {
                showLoader();
                const result = await authenticate(email, senha);

                // Login bem sucedido
                const successMessage = document.createElement('div');
                successMessage.className = 'alert alert-success';
                successMessage.style.position = 'fixed';
                successMessage.style.top = '20px';
                successMessage.style.right = '20px';
                successMessage.style.background = '#4CAF50';
                successMessage.style.color = 'white';
                successMessage.style.padding = '15px';
                successMessage.style.borderRadius = '5px';
                successMessage.style.zIndex = '1000';
                successMessage.textContent = 'Login realizado com sucesso! Redirecionando...';
                document.body.appendChild(successMessage);

                // Simula redirecionamento
                setTimeout(() => {
                    window.location.href = '/dashboard.html'; // Altere para sua página de destino
                }, 2000);

            } catch (error) {
                hideLoader();
                // Mostra erro de credenciais inválidas
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger';
                errorDiv.style.position = 'fixed';
                errorDiv.style.top = '20px';
                errorDiv.style.right = '20px';
                errorDiv.style.background = '#f44336';
                errorDiv.style.color = 'white';
                errorDiv.style.padding = '15px';
                errorDiv.style.borderRadius = '5px';
                errorDiv.style.zIndex = '1000';
                errorDiv.textContent = 'Email ou senha incorretos';
                document.body.appendChild(errorDiv);

                // Remove a mensagem de erro após 3 segundos
                setTimeout(() => {
                    document.body.removeChild(errorDiv);
                }, 3000);
            }
        });
    </script>
</body>

</html>