<div class="content-header">
    <h2 class="page-title">Gráficos e Visualizações</h2>
</div>

<div class="chart-filter-bar">
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filtros dos Gráficos</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="form-label">Localização</label>
                    <select class="form-select" id="graficoLocalSelect">
                        <option value="">Todas as Localizações</option>
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Tipo de Equipamento</label>
                    <select class="form-select" id="graficoTipoSelect">
                        <option value="">Todos os Tipos</option>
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
                <div class="col-md-4 mb-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100" id="aplicarFiltrosBtn">
                        <i class="bi bi-filter"></i> Aplicar Filtros
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0 chart-title">Distribuição por Localização</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="localizacaoChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0 chart-title">Valor por Tipo de Equipamento</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="valorTipoChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 chart-title">Evolução do Patrimônio por Mês</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="evolucaoPatrimonioChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>