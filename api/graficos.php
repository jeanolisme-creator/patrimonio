<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$localId = $_GET['local'] ?? '';
$tipoId = $_GET['tipo'] ?? '';

$data = [];

try {
    // Distribuição por localização
    $query = "SELECT esc.nome, COUNT(e.id) as quantidade 
              FROM escolas esc 
              LEFT JOIN equipamentos e ON esc.id = e.escola_id 
              WHERE 1=1";

    if (!empty($localId)) {
        $query .= " AND esc.id = :localId";
    }

    $query .= " GROUP BY esc.id, esc.nome ORDER BY quantidade DESC";

    $stmt = $db->prepare($query);

    if (!empty($localId)) {
        $stmt->bindParam(':localId', $localId);
    }

    $stmt->execute();

    $data['localizacoes'] = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data['localizacoes'][] = $row;
    }

    // Valor por tipo de equipamento
    $query = "SELECT te.nome, SUM(e.valor) as valor_total 
              FROM tipos_equipamento te 
              LEFT JOIN equipamentos e ON te.id = e.tipo_equipamento_id 
              WHERE 1=1";

    if (!empty($tipoId)) {
        $query .= " AND te.id = :tipoId";
    }

    $query .= " GROUP BY te.id, te.nome ORDER BY valor_total DESC";

    $stmt = $db->prepare($query);

    if (!empty($tipoId)) {
        $stmt->bindParam(':tipoId', $tipoId);
    }

    $stmt->execute();

    $data['valor_tipos'] = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data['valor_tipos'][] = $row;
    }

    // Evolução do patrimônio por mês
    $query = "SELECT 
                DATE_FORMAT(data_aquisicao, '%Y-%m') as mes,
                COUNT(*) as quantidade,
                SUM(valor) as valor_total
              FROM equipamentos 
              WHERE data_aquisicao IS NOT NULL 
              GROUP BY DATE_FORMAT(data_aquisicao, '%Y-%m')
              ORDER BY mes DESC 
              LIMIT 12";

    $stmt = $db->prepare($query);
    $stmt->execute();

    $data['evolucao_mensal'] = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data['evolucao_mensal'][] = $row;
    }

    echo json_encode($data);

} catch (PDOException $e) {
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage(),
        'localizacoes' => [],
        'valor_tipos' => [],
        'evolucao_mensal' => []
    ]);
}
?>