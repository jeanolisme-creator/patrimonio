<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = [];

try {
    // Total de equipamentos
    $query = "SELECT COUNT(*) as total FROM equipamentos";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $data['total_equipamentos'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Equipamentos ativos
    $query = "SELECT COUNT(*) as ativos FROM equipamentos WHERE status = 'ativo'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $data['equipamentos_ativos'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['ativos'];

    // Valor total
    $query = "SELECT SUM(valor) as valor_total FROM equipamentos";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $data['valor_total'] = (float)($result['valor_total'] ?? 0);

    // Tipos de equipamento
    $query = "SELECT te.nome, COUNT(e.id) as quantidade 
              FROM tipos_equipamento te 
              LEFT JOIN equipamentos e ON te.id = e.tipo_equipamento_id 
              GROUP BY te.id, te.nome 
              ORDER BY quantidade DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();

    $data['tipos_equipamento'] = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data['tipos_equipamento'][] = [
            'nome' => $row['nome'],
            'quantidade' => (int)$row['quantidade']
        ];
    }

    // Status dos equipamentos
    $query = "SELECT status, COUNT(*) as quantidade FROM equipamentos GROUP BY status";
    $stmt = $db->prepare($query);
    $stmt->execute();

    $statusData = ['ativo' => 0, 'manutencao' => 0, 'inativo' => 0, 'reservado' => 0];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $statusData[$row['status']] = (int)$row['quantidade'];
    }

    $data['status_equipamentos'] = [
        $statusData['ativo'],
        $statusData['manutencao'],
        $statusData['inativo'],
        $statusData['reservado']
    ];

    // Equipamentos recentes (últimos 10)
    $query = "SELECT e.*, te.nome as tipo_nome, esc.nome as escola_nome 
              FROM equipamentos e 
              LEFT JOIN tipos_equipamento te ON e.tipo_equipamento_id = te.id 
              LEFT JOIN escolas esc ON e.escola_id = esc.id 
              ORDER BY e.created_at DESC 
              LIMIT 10";
    $stmt = $db->prepare($query);
    $stmt->execute();

    $data['equipamentos_recentes'] = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data['equipamentos_recentes'][] = $row;
    }

    echo json_encode($data);

} catch (PDOException $e) {
    echo json_encode([
        'error' => true,
        'message' => 'Erro ao carregar dados do dashboard: ' . $e->getMessage(),
        'total_equipamentos' => 0,
        'equipamentos_ativos' => 0,
        'valor_total' => 0,
        'tipos_equipamento' => [],
        'status_equipamentos' => [0, 0, 0, 0],
        'equipamentos_recentes' => []
    ]);
}
?>