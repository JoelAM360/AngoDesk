// Inicialização do aplicativo
document.addEventListener('DOMContentLoaded', function () {
    // Toggle tema claro/escuro
    document.querySelector(".fa-sun")
        .parentElement.addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");

            // Salvar a preferência de tema no localStorage
            const isDarkTheme = document.body.classList.contains("dark-mode");
            localStorage.setItem("darkTheme", isDarkTheme);
        });
    // Inicialização do menu de navegação
    initializeNavigation();

    // Inicialização dos filtros de tabela
    initializeTableFilters();

    // Inicialização dos controles de tema
    initializeThemeToggle();
});

// Função para inicializar o menu de navegação
function initializeNavigation() {
    const submenus = document.querySelectorAll('.submenu');
    
    submenus.forEach(submenu => {
        const parentLink = submenu.previousElementSibling;
        
        if (parentLink) {
            parentLink.addEventListener('click', function(e) {
                e.preventDefault();
                const isActive = submenu.style.display === 'block';
                
                // Fechar todos os submenus abertos
                document.querySelectorAll('.submenu').forEach(sm => {
                    sm.style.display = 'none';
                });
                
                // Abrir/fechar o submenu atual
                submenu.style.display = isActive ? 'none' : 'block';
            });
        }
    });
}

// Função para inicializar os filtros de tabela
function initializeTableFilters() {
    const filterButtons = document.querySelectorAll('[data-filter]');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            const table = document.querySelector(this.getAttribute('data-target'));
            
            if (table) {
                // Remover a classe ativa de todos os botões de filtro
                filterButtons.forEach(btn => btn.classList.remove('active'));
                
                // Adicionar a classe ativa ao botão clicado
                this.classList.add('active');
                
                // Aplicar o filtro à tabela
                filterTable(table, filter);
            }
        });
    });
}

function filterTable(table, filter) {
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const status = row.getAttribute('data-status');
        
        if (filter === 'all' || status === filter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// Função para inicializar o controle de tema
function initializeThemeToggle() {
    const themeToggle = document.querySelector('.theme-toggle');
    
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            document.body.classList.toggle('dark-theme');
            
            // Salvar a preferência de tema no localStorage
            const isDarkTheme = document.body.classList.contains('dark-theme');
            localStorage.setItem('darkTheme', isDarkTheme);
        });
    }
}