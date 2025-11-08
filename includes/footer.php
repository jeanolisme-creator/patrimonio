            </div>
        </div>
    </div>

    <!-- Modal para Novo Equipamento -->
    <div class="modal fade" id="novoEquipamentoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Novo Equipamento de TI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formNovoEquipamento">
                        <div class="auto-fill-section">
                            <h6 class="form-section-title">Identificação do Equipamento</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Número de Patrimônio *</label>
                                    <input type="text" class="form-control" id="patrimonioInput" name="numero_patrimonio" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipo de Equipamento *</label>
                                    <select class="form-select" id="tipoEquipamentoInput" name="tipo_equipamento" required>
                                        <option value="">Selecione o tipo</option>
                                        <?php
                                        // Carregar tipos de equipamento do banco
                                        $query = "SELECT * FROM tipos_equipamento ORDER BY nome";
                                        $stmt = $db->prepare($query);
                                        $stmt->execute();
                                        
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<option value=\"{$row['id']}\">{$row['nome']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Marca</label>
                                    <input type="text" class="form-control" id="marcaInput" name="marca">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Modelo</label>
                                    <input type="text" class="form-control" id="modeloInput" name="modelo">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h6 class="form-section-title">Localização e Valor</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Localização (Escola) *</label>
                                    <select class="form-select" id="localizacaoInput" name="localizacao" required>
                                        <option value="">Selecione a localização</option>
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
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Localização Detalhada</label>
                                    <input type="text" class="form-control" id="localizacaoDetalheInput" name="localizacao_detalhe" placeholder="Ex: Sala de Informática, Laboratório 2...">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Responsável</label>
                                    <input type="text" class="form-control" id="responsavelInput" name="responsavel">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Valor (R$)</label>
                                    <input type="number" step="0.01" class="form-control" id="valorInput" name="valor" placeholder="0.00">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Data de Aquisição</label>
                                    <input type="date" class="form-control" id="dataAquisicaoInput" name="data_aquisicao">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status *</label>
                                    <select class="form-select" id="statusInput" name="status" required>
                                        <option value="ativo">Ativo</option>
                                        <option value="manutencao">Em Manutenção</option>
                                        <option value="inativo">Inativo</option>
                                        <option value="reservado">Reservado</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h6 class="form-section-title">Especificações Técnicas</h6>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Especificações</label>
                                    <textarea class="form-control" id="especificacoesInput" name="especificacoes" rows="3" placeholder="Processador, RAM, HD, etc..."></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Observações</label>
                                    <textarea class="form-control" id="observacoesInput" name="observacoes" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnSalvarEquipamento">Salvar Equipamento</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Carregamento -->
    <div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                    <p class="mt-2 mb-0">Processando...</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>