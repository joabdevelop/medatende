console.log('executing js >>>>>');

// ===========================================
// FUNÇÕES GLOBAIS (acessíveis de qualquer lugar, ideais para serem chamadas do HTML ou por outros scripts)
// ===========================================

// Adiciona a classe 'hovered' ao item de lista selecionado
let list = document.querySelectorAll(".navigation li");

function activeLink() {
    list.forEach((item) => {
        item.classList.remove("hovered");
    });
    this.classList.add("hovered");
}

list.forEach((item) => item.addEventListener("mouseover", activeLink));

// Função para alternar o dropdown do usuário
function toggleUserDropdown() {
    const dropdown = document.querySelector('.user-dropdown-menu');
    if (dropdown) { // Verificação para garantir que o elemento existe
        dropdown.classList.toggle('active');
    }
}

// Função para inicializar a TreeView
function initTreeView(treeId, options = {}) {
    const openedClass = options.openedClass || 'glyphicon-minus-sign';
    const closedClass = options.closedClass || 'glyphicon-plus-sign';

    const tree = document.getElementById(treeId);
    if (!tree) return;

    tree.classList.add('tree');

    const branches = tree.querySelectorAll('li');
    branches.forEach(branch => {
        const sublist = branch.querySelector('ul');
        if (sublist) {
            branch.classList.add('branch');

            const indicator = document.createElement('span');
            indicator.classList.add('indicator', closedClass);
            indicator.style.cursor = 'pointer';
            indicator.style.marginRight = '5px';

            branch.insertBefore(indicator, branch.firstChild);

            sublist.style.display = 'none';

            indicator.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = indicator.classList.contains(openedClass);
                indicator.classList.toggle(openedClass, !isOpen);
                indicator.classList.toggle(closedClass, isOpen);
                sublist.style.display = isOpen ? 'none' : 'block';
            });

            const clickable = branch.querySelector('a, button');
            if (clickable) {
                clickable.addEventListener('click', (e) => {
                    indicator.click();
                });
            }
        }
    });
}

// Função para capitalizar input (se for chamada por oninput no HTML)
function capitalizeInput(inputElement) {
    if (inputElement && inputElement.value !== undefined) {
        inputElement.value = inputElement.value.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
    }
}


// ===========================================
// MANIPULADORES DE EVENTOS DO DOM (executados após o DOM estar pronto)
// ===========================================
document.addEventListener('DOMContentLoaded', function () {
    // Menu Toggle (Lógica existente)
    // Recomendo mudar de 'toggle.onclick' para 'addEventListener' para consistência
    const toggleButton = document.querySelector(".toggle");
    if (toggleButton) {
        toggleButton.addEventListener('click', function () {
            const navigation = document.querySelector('.navigation');
            const mainContent = document.querySelector('.main-content');
            // 'main' pode não existir, então usa mainContent.parentNode como fallback
            const main = document.querySelector('.main') || mainContent.parentNode; 

            if (navigation) navigation.classList.toggle("active");
            if (main) main.classList.toggle("active");
        });
    }

    // === Listener para abrir/fechar o dropdown do usuário (CORREÇÃO AQUI!) ===
    const userInfoDiv = document.querySelector('.user-info');
    if (userInfoDiv) {
        userInfoDiv.addEventListener('click', toggleUserDropdown); // Anexa o listener aqui
    }

    // Fechar dropdown ao clicar fora (Este já estava correto dentro de DOMContentLoaded)
    const userDropdownContainer = document.querySelector('.user-dropdown-container');
    const dropdown = document.querySelector('.user-dropdown-menu');
    if (userDropdownContainer && dropdown) {
        document.addEventListener('click', function (event) {
            // Se o clique não foi dentro do container do dropdown E o dropdown está ativo
            if (!userDropdownContainer.contains(event.target) && dropdown.classList.contains('active')) {
                dropdown.classList.remove('active');
            }
        });
    }

    // --- CÓDIGO PARA O SUBMENU AO CLICAR ---
    const hasSubmenuItems = document.querySelectorAll('.has-submenu > a');
    hasSubmenuItems.forEach(item => {
        item.addEventListener('click', function (event) {
            if (this.parentNode.classList.contains('has-submenu')) {
                event.preventDefault(); // Previne navegação se tiver submenu
            }
            const parentLi = this.parentNode;
            const submenu = parentLi.querySelector('.submenu');
            if (submenu) {
                parentLi.classList.toggle('active');
                submenu.classList.toggle('active');
            }
        });
    });
 
}); // Fim do DOMContentLoaded principal