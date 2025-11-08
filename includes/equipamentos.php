<div class="content-header">
    <h2 class="page-title">Gestão de Equipamentos de TI</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#novoEquipamentoModal">
        <i class="bi bi-plus-circle"></i> Novo Equipamento
    </button>
</div>

<div class="d-flex justify-content-between mb-3">
    <div class="d-flex">
        <input type="text" class="form-control me-2" id="inputBusca" placeholder="Buscar por patrimônio, modelo ou local..." style="width: 300px;">
        <button class="btn btn-outline-secondary" id="btnBuscar">Buscar</button>
    </div>
    <div>
        <button class="btn btn-outline-success me-2" id="btnImportXLSX">
            <i class="bi bi-file-earmark-excel"></i> Importar XLSX
        </button>
        <button class="btn btn-outline-secondary" id="btnExport">
            <i class="bi bi-download"></i> Exportar
        </button>
    </div>
</div>

<div class="card">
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
                        <th>Valor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="tabela-equipamentos">
                    <tr>
                        <td colspan="7" class="text-center">Carregando equipamentos...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <nav aria-label="Page navigation" class="mt-3">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#">Anterior</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Próximo</a>
                </li>
            </ul>
        </nav>
    </div>
</div>