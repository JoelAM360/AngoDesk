// Inicialização
document.addEventListener("DOMContentLoaded", function () {
    // Inicializar tooltips
    const tooltipTriggerList = document.querySelectorAll(
        '[data-bs-toggle="tooltip"]'
    );
    if (tooltipTriggerList.length > 0) {
        const tooltipList = [...tooltipTriggerList].map(
            (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
        );
    }

    // Código para os botões de filtro
    const filterButtons = document.querySelectorAll(".filter-button");
    const licenseItems = document.querySelectorAll(".license-item");

    filterButtons.forEach((button) => {
        button.addEventListener("click", function () {
            // Atualizar estado dos botões
            filterButtons.forEach((btn) => btn.classList.remove("active"));
            this.classList.add("active");

            // Aplicar filtro
            const filter = this.getAttribute("data-filter");

            licenseItems.forEach((item) => {
                if (filter === "all") {
                    item.style.display = "block";
                } else if (filter === "ending-soon") {
                    // Mostrar licenças activas com menos de 7 dias restantes
                    const isActive = item.classList.contains("active");
                    const tempoText = item.querySelector("h6").textContent;
                    const diasRestantes = parseInt(tempoText.match(/\d+/)[0]);

                    if (isActive && diasRestantes > 0 && diasRestantes <= 7) {
                        item.style.display = "block";
                    } else {
                        item.style.display = "none";
                    }
                } else {
                    if (item.classList.contains(filter)) {
                        item.style.display = "block";
                    } else {
                        item.style.display = "none";
                    }
                }
            });
        });
    });
});
