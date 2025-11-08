<div class="content-header">
    <h2 class="page-title">Relatórios</h2>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filtros do Relatório</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Localização</label>
                <select class="form-select" id="relatorioLocalSelect">
                    <option value="">Todas as localizações</option>
                    <?php
                    // Carregar escolas do banco
                    $query = "SELECT * FROM escolas ORDER BY nome";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value=\"{$row['id']}\">{$row['nome']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tipo de Equipamento</label>
                <select class="form-select" id="relatorioTipoSelect">
                    <option value="">Todos os tipos</option>
                    <?php
                    // Carregar tipos de equipamento
                    $query = "SELECT * FROM tipos_equipamento ORDER BY nome";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value=\"{$row['id']}\">{$row['nome']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" id="relatorioStatusSelect">
                    <option value="">Todos os status</option>
                    <option value="ativo">Ativo</option>
                    <option value="manutencao">Em Manutenção</option>
                    <option value="inativo">Inativo</option>
                    <option value="reservado">Reservado</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Data Inicial</label>
                <input type="date" class="form-control" id="relatorioDataInicial">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Data Final</label>
                <input type="date" class="form-control" id="relatorioDataFinal">
            </div>
        </div>
        <div class="text-end">
            <button class="btn btn-primary" id="gerarRelatorioBtn">
                <i class="bi bi-file-text"></i> Gerar Relatório
            </button>
            <button class="btn btn-secondary" id="limparFiltrosBtn">
                <i class="bi bi-arrow-clockwise"></i> Limpar Filtros
            </button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Resultados do Relatório</h5>
        <div>
            <button class="btn btn-sm btn-success me-2" id="exportarCSVBtn">
                <i class="bi bi-file-earmark-spreadsheet"></i> Exportar CSV
            </button>
            <button class="btn btn-sm btn-danger" id="exportarPDFBtn">
                <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
            </button>
            <button class="btn btn-sm btn-info" id="imprimirRelatorioBtn">
                <i class="bi bi-printer"></i> Imprimir
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="tabelaRelatorio">
                <thead>
                    <tr>
                        <th>Patrimônio</th>
                        <th>Tipo</th>
                        <th>Marca/Modelo</th>
                        <th>Localização</th>
                        <th>Status</th>
                        <th>Valor (R$)</th>
                        <th>Data Aquisição</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7" class="text-center">Selecione os filtros e clique em "Gerar Relatório"</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Resumo do Relatório -->
        <div class="row mt-4" id="resumoRelatorio" style="display: none;">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Resumo do Relatório</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <h4 class="text-primary" id="totalRelatorio">0</h4>
                                <small class="text-muted">Total de Equipamentos</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <h4 class="text-success" id="valorTotalRelatorio">R$ 0,00</h4>
                                <small class="text-muted">Valor Total</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <h4 class="text-info" id="ativosRelatorio">0</h4>
                                <small class="text-muted">Equipamentos Ativos</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <h4 class="text-warning" id="manutencaoRelatorio">0</h4>
                                <small class="text-muted">Em Manutenção</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Detalhes do Equipamento -->
<div class="modal fade" id="detalhesEquipamentoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalhes do Equipamento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detalhesEquipamentoContent">
                <!-- Conteúdo será preenchido via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script>
// Funções específicas para a página de relatórios
document.addEventListener('DOMContentLoaded', function() {
    console.log('Relatórios inicializando...');
    
    // Inicializar datepicker com datas padrão
    const hoje = new Date();
    const umMesAtras = new Date();
    umMesAtras.setMonth(hoje.getMonth() - 1);
    
    document.getElementById('relatorioDataInicial').value = umMesAtras.toISOString().split('T')[0];
    document.getElementById('relatorioDataFinal').value = hoje.toISOString().split('T')[0];
    
    // Event Listeners
    const gerarBtn = document.getElementById('gerarRelatorioBtn');
    const limparBtn = document.getElementById('limparFiltrosBtn');
    const exportarCSVBtn = document.getElementById('exportarCSVBtn');
    const exportarPDFBtn = document.getElementById('exportarPDFBtn');
    const imprimirBtn = document.getElementById('imprimirRelatorioBtn');
    
    if (gerarBtn) {
        gerarBtn.addEventListener('click', gerarRelatorio);
        console.log('Botão Gerar Relatório encontrado e configurado');
    } else {
        console.error('Botão Gerar Relatório não encontrado!');
    }
    
    if (limparBtn) limparBtn.addEventListener('click', limparFiltros);
    if (exportarCSVBtn) exportarCSVBtn.addEventListener('click', exportarCSV);
    if (exportarPDFBtn) exportarPDFBtn.addEventListener('click', exportarPDF);
    if (imprimirBtn) imprimirBtn.addEventListener('click', imprimirRelatorio);
});

async function gerarRelatorio() {
    console.log('Gerando relatório...');
    
    const localId = document.getElementById('relatorioLocalSelect').value;
    const tipoId = document.getElementById('relatorioTipoSelect').value;
    const status = document.getElementById('relatorioStatusSelect').value;
    const dataInicial = document.getElementById('relatorioDataInicial').value;
    const dataFinal = document.getElementById('relatorioDataFinal').value;
    
    console.log('Filtros selecionados:', {
        localId,
        tipoId,
        status,
        dataInicial,
        dataFinal
    });
    
    try {
        // Mostrar loading
        const tbody = document.querySelector('#tabelaRelatorio tbody');
        if (!tbody) {
            console.error('Tabela de resultados não encontrada!');
            return;
        }
        
        tbody.innerHTML = '<tr><td colspan="7" class="text-center"><div class="spinner-border spinner-border-sm" role="status"></div> Gerando relatório...</td></tr>';
        
        // Construir URL com parâmetros
        const params = new URLSearchParams();
        if (localId) params.append('local', localId);
        if (tipoId) params.append('tipo', tipoId);
        if (status) params.append('status', status);
        if (dataInicial) params.append('data_inicial', dataInicial);
        if (dataFinal) params.append('data_final', dataFinal);
        
        const url = `api/relatorios.php?${params.toString()}`;
        
        console.log('Fazendo requisição para:', url);
        
        const response = await fetch(url);
        console.log('Resposta recebida, status:', response.status);
        
        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status} - ${response.statusText}`);
        }
        
        const textoResposta = await response.text();
        console.log('Texto da resposta:', textoResposta);
        
        let dados;
        try {
            dados = JSON.parse(textoResposta);
        } catch (parseError) {
            console.error('Erro ao fazer parse do JSON:', parseError);
            throw new Error('Resposta inválida da API');
        }
        
        console.log('Dados recebidos:', dados);
        
        tbody.innerHTML = '';
        
        if (!Array.isArray(dados)) {
            throw new Error('Resposta da API não é um array');
        }
        
        if (dados.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">Nenhum equipamento encontrado para os filtros selecionados</td></tr>';
            document.getElementById('resumoRelatorio').style.display = 'none';
            return;
        }
        
        // Calcular totais
        let totalEquipamentos = dados.length;
        let valorTotal = 0;
        let ativos = 0;
        let manutencao = 0;
        let inativos = 0;
        let reservados = 0;
        
        dados.forEach(equipamento => {
            valorTotal += parseFloat(equipamento.valor) || 0;
            
            switch(equipamento.status) {
                case 'ativo': ativos++; break;
                case 'manutencao': manutencao++; break;
                case 'inativo': inativos++; break;
                case 'reservado': reservados++; break;
            }
            
            const tr = document.createElement('tr');
            tr.style.cursor = 'pointer';
            tr.onclick = () => mostrarDetalhesEquipamento(equipamento);
            
            tr.innerHTML = `
                <td><strong>${equipamento.numero_patrimonio || 'N/A'}</strong></td>
                <td>${equipamento.tipo_nome || 'N/A'}</td>
                <td>${(equipamento.marca || '') + ' ' + (equipamento.modelo || '')}</td>
                <td>${equipamento.escola_nome || 'N/A'}</td>
                <td><span class="badge ${getStatusBadgeClass(equipamento.status)}">${getStatusText(equipamento.status)}</span></td>
                <td>${formatarMoeda(equipamento.valor)}</td>
                <td>${equipamento.data_aquisicao ? new Date(equipamento.data_aquisicao).toLocaleDateString('pt-BR') : '-'}</td>
            `;
            tbody.appendChild(tr);
        });
        
        // Atualizar resumo
        document.getElementById('totalRelatorio').textContent = totalEquipamentos;
        document.getElementById('valorTotalRelatorio').textContent = formatarMoeda(valorTotal);
        document.getElementById('ativosRelatorio').textContent = ativos;
        document.getElementById('manutencaoRelatorio').textContent = manutencao;
        document.getElementById('resumoRelatorio').style.display = 'block';
        
        console.log('Relatório gerado com sucesso! Total de equipamentos:', totalEquipamentos);
        
    } catch (error) {
        console.error('Erro ao gerar relatório:', error);
        const tbody = document.querySelector('#tabelaRelatorio tbody');
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Erro ao carregar relatório: ' + error.message + '</td></tr>';
        document.getElementById('resumoRelatorio').style.display = 'none';
    }
}

function limparFiltros() {
    document.getElementById('relatorioLocalSelect').value = '';
    document.getElementById('relatorioTipoSelect').value = '';
    document.getElementById('relatorioStatusSelect').value = '';
    
    const hoje = new Date();
    const umMesAtras = new Date();
    umMesAtras.setMonth(hoje.getMonth() - 1);
    
    document.getElementById('relatorioDataInicial').value = umMesAtras.toISOString().split('T')[0];
    document.getElementById('relatorioDataFinal').value = hoje.toISOString().split('T')[0];
    
    const tbody = document.querySelector('#tabelaRelatorio tbody');
    tbody.innerHTML = '<tr><td colspan="7" class="text-center">Selecione os filtros e clique em "Gerar Relatório"</td></tr>';
    document.getElementById('resumoRelatorio').style.display = 'none';
}

function mostrarDetalhesEquipamento(equipamento) {
    const modalContent = document.getElementById('detalhesEquipamentoContent');
    
    modalContent.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6>Informações Básicas</h6>
                <table class="table table-sm">
                    <tr>
                        <td><strong>Patrimônio:</strong></td>
                        <td>${equipamento.numero_patrimonio || 'N/A'}</td>
                    </tr>
                    <tr>
                        <td><strong>Tipo:</strong></td>
                        <td>${equipamento.tipo_nome || 'N/A'}</td>
                    </tr>
                    <tr>
                        <td><strong>Marca/Modelo:</strong></td>
                        <td>${(equipamento.marca || '') + ' ' + (equipamento.modelo || '')}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td><span class="badge ${getStatusBadgeClass(equipamento.status)}">${getStatusText(equipamento.status)}</span></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Localização</h6>
                <table class="table table-sm">
                    <tr>
                        <td><strong>Escola:</strong></td>
                        <td>${equipamento.escola_nome || 'N/A'}</td>
                    </tr>
                    <tr>
                        <td><strong>Local:</strong></td>
                        <td>${equipamento.localizacao || 'Não informado'}</td>
                    </tr>
                    <tr>
                        <td><strong>Responsável:</strong></td>
                        <td>${equipamento.responsavel || 'Não informado'}</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-6">
                <h6>Valor e Data</h6>
                <table class="table table-sm">
                    <tr>
                        <td><strong>Valor:</strong></td>
                        <td>${formatarMoeda(equipamento.valor)}</td>
                    </tr>
                    <tr>
                        <td><strong>Data Aquisição:</strong></td>
                        <td>${equipamento.data_aquisicao ? new Date(equipamento.data_aquisicao).toLocaleDateString('pt-BR') : 'Não informada'}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Observações</h6>
                <p>${equipamento.observacoes || 'Nenhuma observação cadastrada.'}</p>
            </div>
        </div>
        ${equipamento.especificacoes ? `
        <div class="row mt-3">
            <div class="col-12">
                <h6>Especificações Técnicas</h6>
                <div class="bg-light p-3 rounded">
                    <pre class="mb-0">${equipamento.especificacoes}</pre>
                </div>
            </div>
        </div>
        ` : ''}
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('detalhesEquipamentoModal'));
    modal.show();
}

function getStatusBadgeClass(status) {
    switch(status) {
        case 'ativo': return 'bg-success';
        case 'manutencao': return 'bg-warning';
        case 'inativo': return 'bg-danger';
        case 'reservado': return 'bg-info';
        default: return 'bg-secondary';
    }
}

function getStatusText(status) {
    switch(status) {
        case 'ativo': return 'Ativo';
        case 'manutencao': return 'Em Manutenção';
        case 'inativo': return 'Inativo';
        case 'reservado': return 'Reservado';
        default: return status || 'Desconhecido';
    }
}

function formatarMoeda(valor) {
    return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(valor || 0);
}

function exportarCSV() {
    alert('Funcionalidade de exportar CSV será implementada em breve!');
}

function exportarPDF() {
    alert('Funcionalidade de exportar PDF será implementada em breve!');
}

function imprimirRelatorio() {
    window.print();
}

// Testar a API de relatórios
window.testarRelatorios = async function() {
    console.log('=== TESTANDO API RELATÓRIOS ===');
    try {
        const response = await fetch('api/relatorios.php');
        const data = await response.json();
        console.log('API Relatórios funcionando:', data);
        return data;
    } catch (error) {
        console.error('API Relatórios com erro:', error);
        return null;
    }
};
</script>