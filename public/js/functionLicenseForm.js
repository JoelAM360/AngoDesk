// Função para selecionar período
function selectPeriod(element, dias) {
    // Remover classe selected de todas as opções
    document.querySelectorAll('.option-card').forEach(card => {
        card.classList.remove('selected');
    });

    // Adicionar classe selected ao elemento clicado
    element.classList.add('selected');

    // Selecionar o radio button correspondente
    document.getElementById('period' + dias).checked = true;

    // Limpar o campo de dias personalizado
    const customDays = document.getElementById('customDays');
    if (customDays) {
        customDays.value = '';
    }

    // Atualizar o resumo
    updateSummary(dias);
}

// Função para atualizar o resumo com base nos dias selecionados
function updateSummary(dias) {
    document.getElementById('periodoResumo').textContent = dias + ' dias';

    // Calcular nova data de expiração
    const dataAtual = new Date();
    dataAtual.setDate(dataAtual.getDate() + parseInt(dias));

    // Formatar a data para exibição
    const dia = String(dataAtual.getDate()).padStart(2, '0');
    const mes = String(dataAtual.getMonth() + 1).padStart(2, '0');
    const ano = dataAtual.getFullYear();

    document.getElementById('dataExpiracaoResumo').textContent = `${dia}/${mes}/${ano}`;
}

// Função principal quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', function () {
    const empresaSelect = document.getElementById('empresa_id');
    const novoClienteCollapse = document.getElementById('novoClienteCollapse');
    const novoClienteBtn = document.querySelector('[data-bs-target="#novoClienteCollapse"]');
    const form = document.querySelector('form');
    const customDaysInput = document.getElementById('customDays');
    const personalizarDiasCheckbox = document.getElementById('personalizarDias');



    // Função para atualizar campos do novo cliente
    function updateNewClientFields() {
        const novoClienteInputs = novoClienteCollapse.querySelectorAll('input, select, textarea');

        if (empresaSelect.value) {
            // Cliente existente foi selecionado, desabilitar e limpar campos de novo cliente
            novoClienteInputs.forEach(input => {
                input.disabled = true;
                // Limpar apenas campos de texto/número, não botões
                if (input.type !== 'button' && input.type !== 'submit') {
                    if (input.type === 'select-one') {
                        input.selectedIndex = 0;
                    } else {
                        input.value = '';
                    }
                }
            });

            // Fechar o collapse
            try {
                let bsCollapse = bootstrap.Collapse.getInstance(novoClienteCollapse);
                if (bsCollapse) {
                    bsCollapse.hide();
                } else {
                    new bootstrap.Collapse(novoClienteCollapse, { hide: true });
                }
            } catch (e) {
                // Fallback se o objeto bootstrap não estiver disponível
                $(novoClienteCollapse).collapse('hide');
            }
        } else {
            // Nenhum cliente foi selecionado, habilitar campos de novo cliente
            novoClienteInputs.forEach(input => {
                input.disabled = false;
            });
        }
    }

    // Quando o select de empresa mudar
    empresaSelect.addEventListener('change', () => {
        console.log('Empresa selecionada:', empresaSelect.value); 

        //Separar ID e NIF
        const [empresaId, nif] = empresaSelect.value.split('#');
        document.getElementById('nif').value = nif || ''; // Atualizar o campo NIF
        document.getElementById('id_empresa').value = empresaId || ''; // Atualizar o campo NIF

        console.log('NIF Input da empresa:', document.getElementById('nif'));
        console.log('ID Empresa ', document.getElementById('id_empresa'));

    });

    //Personalizar dias checkbox
    if (personalizarDiasCheckbox) {

        personalizarDiasCheckbox.addEventListener('change', function () {
            if (this.checked) {
                // Mostrar campo de dias personalizado
                customDaysInput.disabled = false;
                customDaysInput.focus();

                // Limpar o valor do campo de dias personalizado
                document.querySelectorAll('.option-card').forEach(card => {
                    card.classList.remove('selected');
                });

                // Desmarcar os radio buttons de período fixo
                document.getElementById('period30').checked = false;
                document.getElementById('period90').checked = false;
                document.getElementById('period180').checked = false;
                document.getElementById('period365').checked = false;
            } else {
                // Esconder campo de dias personalizado e limpar valor
                customDaysInput.disabled = true;
                customDaysInput.value = '';
            }
        });
    }

    //Preencher o campo de dias personalizado se já estiver preenchido
    customDaysInput.addEventListener('input', (e) => {
        let days = parseInt(customDaysInput.value)
        if (days >= 1 && days <= 730) {
            document.getElementById('periodoResumo').textContent = days + ' dias';
        } 
    });


    // Quando o botão de novo cliente for clicado
    if (novoClienteBtn) {
        novoClienteBtn.addEventListener('click', function () {
            empresaSelect.value = '';
            updateNewClientFields();
        });
    }

    // Quando o collapse de novo cliente abrir
    novoClienteCollapse.addEventListener('shown.bs.collapse', function () {
        // Limpar o select de empresa existente
        empresaSelect.value = '';
        updateNewClientFields();
    });


    // Lidar com o envio do formulário
    form.addEventListener('submit', function (e) {
        // Verificar se cliente foi selecionado ou novo cliente foi preenchido
        const empresaId = empresaSelect.value;
        const novoNome = document.getElementById('nome').value;
        const novoNif = document.getElementById('nif').value;

        if (!empresaId && (!novoNome || !novoNif)) {
            e.preventDefault(); // Impedir envio apenas se faltarem dados críticos
            alert('Por favor, selecione um cliente existente ou preencha os dados do novo cliente (nome e NIF são obrigatórios).');
            return;
        }

        // Verificar seleção de dias
        const radioDias = document.querySelector('input[name="dias"]:checked');
        const diasCustom = customDaysInput ? customDaysInput.value : '';

        if (!radioDias && !diasCustom) {
            e.preventDefault();
            alert('Por favor, selecione um período de validade para a licença.');
            return;
        }

        // Se chegou aqui, o formulário será enviado normalmente
        // Desabilitar os campos de novo cliente se uma empresa existente foi selecionada
        if (empresaId) {
            const novoClienteInputs = novoClienteCollapse.querySelectorAll('input, select, textarea');
            novoClienteInputs.forEach(input => {
                if (input.type !== 'button' && input.type !== 'submit' && input.type !== 'hidden') {
                    input.disabled = true;
                }
            });
        }
    });
});

// Função para selecionar preços:
function selectPrice(sessao, level) {
    const type = document.getElementById("tipo_licenca").value; // ← pega o valor correto ("Web" ou "Desktop")

    let price = {};

    if (level == 1) {
        // Nível 2 (N2)
        price = {
            'Web': {
                "ilimitado": 9500.0
            },
            'Desktop': {
                "ilimitado": 10500
            }
        };
    } else if (level == 2) {
        // Nível 1 (N1)
        price = {
            'Web': {
                'ia': 10000,
                'iaw': 16000,
            },
            'Desktop': { // Ajustar Preço do DeskTop:
                1: 5500,
                3: 20500,
                5: 12500,
                8: 44500,
                "ilimitado": 56500
            }
        };
    }

    // Verifica se existe preço para o tipo e sessão escolhidos
    if (price[type] && price[type][sessao.value]) {
        const precoBase = price[type][sessao.value];

        // Atualiza os elementos do HTML
        document.getElementById('mes6').innerText =
            "AOA " + (precoBase / 2).toLocaleString('pt-AO') + ",00";

        document.getElementById('1ano').innerText =
            "AOA " + precoBase.toLocaleString('pt-AO') + ",00";
    } else {
        // Caso algo não seja encontrado
        document.getElementById('mes6').innerText = "—";
        document.getElementById('1ano').innerText = "—";
    }
}

function selectPriceWhatsApp(sessao, level) {
    let mes6 = document.getElementById('mes6')
    let ano1 = document.getElementById('1ano')
    let tipo_licenca = document.getElementById("tipo_licenca").value

    if (sessao.checked) { 
        if (level == 2) {
            mes6.innerText = (tipo_licenca == 'web') ? "AOA 8.000,00" : "AOA 12.000,00";
            ano1.innerText = (tipo_licenca == 'web') ? "AOA 16.000,00" : "AOA 15.000,00";
        }
    } else {
        if (level == 2) {
            mes6.innerText = (tipo_licenca == 'web') ? "AOA 5.000,00" : "AOA 7.000,00";
            ano1.innerText = (tipo_licenca == 'web') ? "AOA 10.000,00" : "AOA 12.000,00";
        }
    }
}

function changePrice(level) {
    selectPriceWhatsApp(document.getElementById('withWhatsApp'), level)
}