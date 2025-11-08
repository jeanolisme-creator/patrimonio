// Dados das escolas e equipamentos
let escolasData = [];
let equipamentosData = [];
let dashboardData = {};

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    console.log('Sistema de Patrimônio de TI inicializando...');
    carregarDadosIniciais();
    inicializarNavegacao();
    
    // Event listeners
    document.getElementById('btnBuscar')?.addEventListener('click', buscarEquipamentos);
    document.getElementById('btnSalvarEquipamento')?.addEventListener('click', salvarEquipamento);
    document.getElementById('aplicarFiltrosBtn')?.addEventListener('click', aplicarFiltrosGraficos);
});

// Função para inicializar navegação
function inicializarNavegacao() {
    console.log('Inicializando navegação...');
    
    // Navegação entre seções
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove a classe active de todos os links
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            // Adiciona a classe active apenas ao link clicado
            this.classList.add('active');
            
            // Esconde todas as seções de conteúdo
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Mostra apenas a seção correspondente
            const sectionId = this.getAttribute('data-section');
            const section = document.getElementById(sectionId);
            if (section) {
                section.classList.add('active');
                console.log('Navegando para:', sectionId);
                
                // Recarregar dados específicos da seção
                switch(sectionId) {
                    case 'dashboard':
                        carregarDadosDashboard();
                        break;
                    case 'equipamentos':
                        carregarEquipamentos();
                        break;
                    case 'graficos':
                        carregarGraficos();
                        break;
                    case 'relatorios':
                        // Não precisa carregar nada inicialmente
                        break;
                }
            }
        });
    });
}

// Função para carregar dados iniciais
async function carregarDadosIniciais() {
    console.log('Carregando dados iniciais...');
    try {
        // Carregar dados do dashboard
        await carregarDadosDashboard();
        
        // Carregar escolas
        const responseEscolas = await fetch('api/equipamentos.php?action=getEscolas');
        if (!responseEscolas.ok) throw new Error('Erro ao carregar escolas');
        escolasData = await responseEscolas.json();
        console.log('Escolas carregadas:', escolasData.length);
        
        // Preencher selects
        preencherSelectEscolas();
        
    } catch (error) {
        console.error('Erro ao carregar dados iniciais:', error);
    }
}

// Função para carregar dados do dashboard
async function carregarDadosDashboard() {
    try {
        console.log('Carregando dashboard...');
        const response = await fetch('api/dashboard.php');
        if (!response.ok) throw new Error('Erro na resposta do dashboard');
        
        dashboardData = await response.json();
        console.log('Dados do dashboard:', dashboardData);
        
        atualizarDashboard();
        inicializarGraficos();
        
    } catch (error) {
        console.error('Erro ao carregar dashboard:', error);
        // Dados de fallback
        dashboardData = {
            total_equipamentos: 0,
            equipamentos_ativos: 0,
            valor_total: 0,
            tipos_equipamento: [],
            status_equipamentos: [0, 0, 0, 0],
            equipamentos_recentes: []
        };
        atualizarDashboard();
    }
}

// Função para carregar equipamentos
async function carregarEquipamentos() {
    try {
        console.log('Carregando equipamentos...');
        const response = await fetch('api/equipamentos.php?action=getAll');
        if (!response.ok) throw new Error('Erro ao carregar equipamentos');
        
        equipamentosData = await response.json();
        console.log('Equipamentos carregados:', equipamentosData.length);
        preencherTabelaEquipamentos();
        
    } catch (error) {
        console.error('Erro ao carregar equipamentos:', error);
        equipamentosData = [];
        preencherTabelaEquipamentos();
    }
}

// Função para carregar gráficos
async function carregarGraficos() {
    try {
        console.log('Carregando gráficos...');
        await inicializarGraficosSecao();
    } catch (error) {
        console.error('Erro ao carregar gráficos:', error);
    }
}

// Função para atualizar o dashboard com os dados
function atualizarDashboard() {
    console.log('Atualizando dashboard...');
    
    // Atualizar cards
    document.getElementById('total-equipamentos').textContent = dashboardData.total_equipamentos || 0;
    document.getElementById('equipamentos-ativos').textContent = dashboardData.equipamentos_ativos || 0;
    document.getElementById('valor-total').textContent = formatarMoeda(dashboardData.valor_total || 0);
    
    // Atualizar equipamentos recentes
    preencherEquipamentosRecentes();
}

// Função para preencher equipamentos recentes
function preencherEquipamentosRecentes() {
    const tbody = document.getElementById('tabela-equipamentos-recentes');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    
    const recentes = dashboardData.equipamentos_recentes || [];
    
    if (recentes.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center">Nenhum equipamento recente</td></tr>';
        return;
    }
    
    recentes.forEach(equipamento => {
        const tr = document.createElement('tr');
        
        let statusClass = 'status-active';
        let statusText = 'Ativo';
        
        switch(equipamento.status) {
            case 'manutencao':
                statusClass = 'status-maintenance';
                statusText = 'Em Manutenção';
                break;
            case 'inativo':
                statusClass = 'status-inactive';
                statusText = 'Inativo';
                break;
            case 'reservado':
                statusClass = 'status-reserved';
                statusText = 'Reservado';
                break;
        }
        
        tr.innerHTML = `
            <td><span class="patrimonio-num">${equipamento.numero_patrimonio}</span></td>
            <td>${equipamento.tipo_nome}</td>
            <td>${equipamento.marca} ${equipamento.modelo}</td>
            <td>${equipamento.escola_nome}</td>
            <td><span class="equipment-status ${statusClass}"></span>${statusText}</td>
            <td>${equipamento.data_aquisicao ? new Date(equipamento.data_aquisicao).toLocaleDateString('pt-BR') : '-'}</td>
        `;
        
        tbody.appendChild(tr);
    });
}

// Função para preencher select de escolas
function preencherSelectEscolas() {
    console.log('Preenchendo selects de escolas...');
    const selects = [
        document.getElementById('graficoLocalSelect'),
        document.getElementById('relatorioLocalSelect'),
        document.getElementById('localizacaoInput')
    ];
    
    selects.forEach(select => {
        if (select) {
            // Limpar options existentes (mantendo a primeira)
            while (select.options.length > 1) {
                select.remove(1);
            }
            
            escolasData.forEach(escola => {
                const option = document.createElement('option');
                option.value = escola.id;
                option.textContent = escola.nome;
                select.appendChild(option);
            });
        }
    });
}

// Função para preencher tabela de equipamentos
function preencherTabelaEquipamentos() {
    const tbody = document.getElementById('tabela-equipamentos');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    
    if (equipamentosData.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center">Nenhum equipamento encontrado</td></tr>';
        return;
    }
    
    equipamentosData.forEach(equipamento => {
        const tr = document.createElement('tr');
        
        // Determinar classe de status
        let statusClass = 'status-active';
        let statusText = 'Ativo';
        
        switch(equipamento.status) {
            case 'manutencao':
                statusClass = 'status-maintenance';
                statusText = 'Em Manutenção';
                break;
            case 'inativo':
                statusClass = 'status-inactive';
                statusText = 'Inativo';
                break;
            case 'reservado':
                statusClass = 'status-reserved';
                statusText = 'Reservado';
                break;
        }
        
        tr.innerHTML = `
            <td><span class="patrimonio-num">${equipamento.numero_patrimonio}</span></td>
            <td>${equipamento.tipo_nome}</td>
            <td>${equipamento.marca} ${equipamento.modelo}</td>
            <td>${equipamento.escola_nome}</td>
            <td><span class="equipment-status ${statusClass}"></span>${statusText}</td>
            <td>${formatarMoeda(equipamento.valor)}</td>
            <td>
                <button class="btn btn-sm btn-info me-1" onclick="editarEquipamento('${equipamento.id}')">Editar</button>
                <button class="btn btn-sm btn-danger" onclick="excluirEquipamento('${equipamento.id}')">Excluir</button>
            </td>
        `;
        
        tbody.appendChild(tr);
    });
}

// Função para buscar equipamentos
function buscarEquipamentos() {
    const termo = document.getElementById('inputBusca').value.toLowerCase();
    const tbody = document.getElementById('tabela-equipamentos');
    const linhas = tbody.getElementsByTagName('tr');
    
    for (let i = 0; i < linhas.length; i++) {
        const linha = linhas[i];
        const texto = linha.textContent.toLowerCase();
        if (texto.includes(termo)) {
            linha.style.display = '';
        } else {
            linha.style.display = 'none';
        }
    }
}

// Função para salvar novo equipamento
async function salvarEquipamento() {
    const form = document.getElementById('formNovoEquipamento');
    
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    const formData = new FormData(form);
    formData.append('action', 'create');
    
    try {
        const response = await fetch('api/equipamentos.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Equipamento salvo com sucesso!');
            document.getElementById('novoEquipamentoModal').querySelector('.btn-close').click();
            form.reset();
            
            // Recarregar dados
            carregarDadosDashboard();
            carregarEquipamentos();
        } else {
            alert('Erro ao salvar equipamento: ' + result.message);
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Erro ao salvar equipamento');
    }
}

// Função para editar equipamento
function editarEquipamento(id) {
    alert(`Editando equipamento ID: ${id} (Funcionalidade de exemplo)`);
}

// Função para excluir equipamento
async function excluirEquipamento(id) {
    if (confirm('Tem certeza que deseja excluir este equipamento?')) {
        try {
            const response = await fetch('api/equipamentos.php?action=delete&id=' + id);
            const result = await response.json();
            
            if (result.success) {
                alert('Equipamento excluído com sucesso!');
                // Recarregar dados
                carregarDadosDashboard();
                carregarEquipamentos();
            } else {
                alert('Erro ao excluir equipamento: ' + result.message);
            }
        } catch (error) {
            console.error('Erro:', error);
            alert('Erro ao excluir equipamento');
        }
    }
}

// Função para aplicar filtros aos gráficos
function aplicarFiltrosGraficos() {
    const localId = document.getElementById('graficoLocalSelect').value;
    const tipo = document.getElementById('graficoTipoSelect').value;
    
    console.log('Aplicando filtros:', { localId, tipo });
    inicializarGraficosSecao(localId, tipo);
}

// Função para inicializar gráficos
function inicializarGraficos() {
    console.log('Inicializando gráficos do dashboard...');
    
    // Gráfico de tipos de equipamento
    const tiposCtx = document.getElementById('tipoEquipamentoChart');
    if (tiposCtx) {
        if (window.tiposChartInstance) {
            window.tiposChartInstance.destroy();
        }
        
        const tiposData = dashboardData.tipos_equipamento || [];
        
        window.tiposChartInstance = new Chart(tiposCtx, {
            type: 'bar',
            data: {
                labels: tiposData.map(t => t.nome),
                datasets: [{
                    label: 'Quantidade',
                    data: tiposData.map(t => t.quantidade),
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(255, 205, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Quantidade'
                        }
                    }
                }
            }
        });
    }
    
    // Gráfico de status dos equipamentos
    const statusCtx = document.getElementById('statusEquipamentoChart');
    if (statusCtx) {
        if (window.statusChartInstance) {
            window.statusChartInstance.destroy();
        }
        
        const statusData = dashboardData.status_equipamentos || [0, 0, 0, 0];
        
        window.statusChartInstance = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Ativo', 'Em Manutenção', 'Inativo', 'Reservado'],
                datasets: [{
                    data: statusData,
                    backgroundColor: [
                        'rgb(40, 167, 69)',
                        'rgb(255, 193, 7)',
                        'rgb(220, 53, 69)',
                        'rgb(23, 162, 184)'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
}

// Função para inicializar gráficos da seção de gráficos
async function inicializarGraficosSecao(localId = '', tipoId = '') {
    console.log('Inicializando gráficos da seção...');
    
    try {
        const response = await fetch(`api/graficos.php?local=${localId}&tipo=${tipoId}`);
        const dados = await response.json();
        
        // Gráfico de Distribuição por Localização
        const localizacaoCtx = document.getElementById('localizacaoChart');
        if (localizacaoCtx) {
            if (window.localizacaoChartInstance) window.localizacaoChartInstance.destroy();
            
            window.localizacaoChartInstance = new Chart(localizacaoCtx, {
                type: 'pie',
                data: {
                    labels: dados.localizacoes?.map(l => l.nome) || [],
                    datasets: [{
                        data: dados.localizacoes?.map(l => l.quantidade) || [],
                        backgroundColor: [
                            'rgb(54, 162, 235)',
                            'rgb(255, 99, 132)',
                            'rgb(255, 205, 86)',
                            'rgb(75, 192, 192)',
                            'rgb(153, 102, 255)'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
        
        // Gráfico de Valor por Tipo de Equipamento
        const valorTipoCtx = document.getElementById('valorTipoChart');
        if (valorTipoCtx) {
            if (window.valorTipoChartInstance) window.valorTipoChartInstance.destroy();
            
            window.valorTipoChartInstance = new Chart(valorTipoCtx, {
                type: 'bar',
                data: {
                    labels: dados.valor_tipos?.map(t => t.nome) || [],
                    datasets: [{
                        label: 'Valor Total (R$)',
                        data: dados.valor_tipos?.map(t => t.valor_total) || [],
                        backgroundColor: 'rgba(54, 162, 235, 0.7)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
        
        // Gráfico de Evolução do Patrimônio por Mês
        inicializarGraficoEvolucaoMensal(dados);
        
    } catch (error) {
        console.error('Erro ao carregar dados dos gráficos:', error);
    }
}

// Função para inicializar gráfico de evolução mensal
function inicializarGraficoEvolucaoMensal(dados) {
    const evolucaoCtx = document.getElementById('evolucaoPatrimonioChart');
    if (!evolucaoCtx) return;

    if (window.evolucaoChartInstance) {
        window.evolucaoChartInstance.destroy();
    }

    // Ordenar dados por mês (mais antigo primeiro)
    const dadosOrdenados = [...(dados.evolucao_mensal || [])].reverse();
    
    // Se não houver dados, criar dados de exemplo
    if (dadosOrdenados.length === 0) {
        const hoje = new Date();
        const meses = [];
        const quantidades = [];
        const valores = [];
        
        for (let i = 5; i >= 0; i--) {
            const data = new Date(hoje.getFullYear(), hoje.getMonth() - i, 1);
            const mes = data.toLocaleDateString('pt-BR', { month: 'short', year: '2-digit' });
            meses.push(mes);
            quantidades.push(Math.floor(Math.random() * 10) + 5);
            valores.push(Math.floor(Math.random() * 20000) + 10000);
        }
        
        window.evolucaoChartInstance = new Chart(evolucaoCtx, {
            type: 'line',
            data: {
                labels: meses,
                datasets: [
                    {
                        label: 'Quantidade de Equipamentos',
                        data: quantidades,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        yAxisID: 'y',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Valor Total (R$)',
                        data: valores,
                        borderColor: 'rgb(255, 99, 132)',
                        backgroundColor: 'rgba(255, 99, 132, 0.1)',
                        yAxisID: 'y1',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Mês'
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Quantidade'
                        },
                        beginAtZero: true
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Valor (R$)'
                        },
                        beginAtZero: true,
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.dataset.yAxisID === 'y1') {
                                    label += formatarMoeda(context.parsed.y);
                                } else {
                                    label += context.parsed.y;
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
        return;
    }
    
    const meses = dadosOrdenados.map(item => {
        const [ano, mes] = item.mes.split('-');
        const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dec'];
        return `${meses[parseInt(mes)-1]}/${ano}`;
    });

    const quantidades = dadosOrdenados.map(item => item.quantidade);
    const valores = dadosOrdenados.map(item => item.valor_total);

    window.evolucaoChartInstance = new Chart(evolucaoCtx, {
        type: 'line',
        data: {
            labels: meses,
            datasets: [
                {
                    label: 'Quantidade de Equipamentos',
                    data: quantidades,
                    borderColor: 'rgb(54, 162, 235)',
                    backgroundColor: 'rgba(54, 162, 235, 0.1)',
                    yAxisID: 'y',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Valor Total (R$)',
                    data: valores,
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.1)',
                    yAxisID: 'y1',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Mês'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Quantidade'
                    },
                    beginAtZero: true
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Valor (R$)'
                    },
                    beginAtZero: true,
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.dataset.yAxisID === 'y1') {
                                label += formatarMoeda(context.parsed.y);
                            } else {
                                label += context.parsed.y;
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
}

// Funções auxiliares
function formatarMoeda(valor) {
    return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(valor || 0);
}

// Função para debug do sistema
window.debugSistema = function() {
    console.log('=== DEBUG DO SISTEMA ===');
    console.log('Dashboard Data:', dashboardData);
    console.log('Escolas Data:', escolasData);
    console.log('Equipamentos Data:', equipamentosData);
    console.log('Chart Instances:', {
        tipos: window.tiposChartInstance,
        status: window.statusChartInstance,
        localizacao: window.localizacaoChartInstance,
        valorTipo: window.valorTipoChartInstance,
        evolucao: window.evolucaoChartInstance
    });
    console.log('========================');
};

// Função para testar APIs
window.testarAPIs = async function() {
    console.log('=== TESTANDO APIs ===');
    
    try {
        const apis = [
            'api/dashboard.php',
            'api/equipamentos.php?action=getAll',
            'api/equipamentos.php?action=getEscolas',
            'api/graficos.php',
            'api/relatorios.php'
        ];
        
        for (const api of apis) {
            try {
                const response = await fetch(api);
                const data = await response.json();
                console.log(`✅ ${api}:`, data);
            } catch (error) {
                console.log(`❌ ${api}:`, error.message);
            }
        }
    } catch (error) {
        console.error('Erro no teste de APIs:', error);
    }
};

// Inicializar tooltips do Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Exportar funções para uso global
window.carregarDadosDashboard = carregarDadosDashboard;
window.carregarEquipamentos = carregarEquipamentos;
window.carregarGraficos = carregarGraficos;
window.formatarMoeda = formatarMoeda;