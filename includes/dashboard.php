<h2 class="page-title"><strong>Dashboard - <?php echo date('Y'); ?></strong></h2>

<div class="dashboard-grid">
    <!-- Total de Equipamentos -->
    <div class="card card-dashboard dashboard-card">
        <div class="stat-card">
            <i class="bi bi-pc-display stat-icon text-primary"></i>
            <div class="stat-number text-primary" id="total-equipamentos">0</div>
            <div class="stat-title">Total de Equipamentos</div>
            <span class="stat-trend trend-up bg-light">+12% <i class="bi bi-arrow-up"></i></span>
        </div>
    </div>
    
    <!-- Equipamentos Ativos -->
    <div class="card card-dashboard dashboard-card">
        <div class="stat-card">
            <i class="bi bi-check-circle stat-icon text-success"></i>
            <div class="stat-number text-success" id="equipamentos-ativos">0</div>
            <div class="stat-title">Equipamentos Ativos</div>
            <span class="stat-trend trend-up bg-light">+8% <i class="bi bi-arrow-up"></i></span>
        </div>
    </div>
    
    <!-- Valor Total do Patrimônio -->
    <div class="card card-dashboard dashboard-card">
        <div class="stat-card">
            <i class="bi bi-currency-dollar stat-icon text-info"></i>
            <div class="stat-number text-info" id="valor-total">R$ 0,00</div>
            <div class="stat-title">Valor Total do Patrimônio</div>
            <span class="stat-trend trend-up bg-light">+15% <i class="bi bi-arrow-up"></i></span>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 chart-title">Distribuição de Equipamentos por Tipo</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="tipoEquipamentoChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 chart-title">Status dos Equipamentos</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="statusEquipamentoChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Equipamentos Recentes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Patrimônio</th>
                                <th>Tipo</th>
                                <th>Modelo</th>
                                <th>Localização</th>
                                <th>Status</th>
                                <th>Data de Aquisição</th>
                            </tr>
                        </thead>
                        <tbody id="tabela-equipamentos-recentes">
                            <tr>
                                <td colspan="6" class="text-center">Carregando...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>