<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$localId = $_GET['local'] ?? '';
$tipoId = $_GET['tipo'] ?? '';
$status = $_GET['status'] ?? '';
$dataInicial = $_GET['data_inicial'] ?? '';
$dataFinal = $_GET['data_final'] ?? '';

$query = "SELECT e.*, te.nome as tipo_nome, esc.nome as escola_nome 
          FROM equipamentos e 
          LEFT JOIN tipos_equipamento te ON e.tipo_equipamento_id = te.id 
          LEFT JOIN escolas esc ON e.escola_id = esc.id 
          WHERE 1=1";

$params = [];

if (!empty($localId)) {
    $query .= " AND e.escola_id = :localId";
    $params[':localId'] = $localId;
}

if (!empty($tipoId)) {
    $query .= " AND e.tipo_equipamento_id = :tipoId";
    $params[':tipoId'] = $tipoId;
}

if (!empty($status)) {
    $query .= " AND e.status = :status";
    $params[':status'] = $status;
}

if (!empty($dataInicial)) {
    $query .= " AND e.data_aquisicao >= :dataInicial";
    $params[':dataInicial'] = $dataInicial;
}

if (!empty($dataFinal)) {
    $query .= " AND e.data_aquisicao <= :dataFinal";
    $params[':dataFinal'] = $dataFinal;
}

$query .= " ORDER BY e.numero_patrimonio";

$stmt = $db->prepare($query);
$stmt->execute($params);

$equipamentos = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $equipamentos[] = $row;
}

echo json_encode($equipamentos);
?>