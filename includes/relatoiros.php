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
                <label class="form-label">Tipo de Relatório</label>
                <select class="form-select" id="relatorioTipoRelatorioSelect">
                    <option value="inventario">Inventário Completo</option>
                    <option value="valor">Valor por Localização</option>
                    <option value="manutencao">Equipamentos em Manutenção</option>
                    <option value="ativos">Equipamentos Ativos</option>
                </select>
            </div>
        </div>
        <div class="text-end">
            <button class="btn btn-primary" id="gerarRelatorioBtn">
                <i class="bi bi-file-text"></i> Gerar Relatório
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
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="tabelaRelatorio">
                <thead>
                    <tr>
                        <th>Patrimônio</th>
                        <th>Tipo</th>
                        <th>Modelo</th>
                        <th>Localização</th>
                        <th>Status</th>
                        <th>Valor (R$)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center">Selecione os filtros e clique em "Gerar Relatório"</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>