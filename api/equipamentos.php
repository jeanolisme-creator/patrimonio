<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Configurar CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

try {
    switch($action) {
        case 'getAll':
            getAllEquipamentos($db);
            break;
        case 'getEscolas':
            getEscolas($db);
            break;
        case 'create':
            createEquipamento($db);
            break;
        case 'delete':
            deleteEquipamento($db);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Ação não especificada']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}

function getAllEquipamentos($db) {
    $query = "SELECT e.*, te.nome as tipo_nome, esc.nome as escola_nome 
              FROM equipamentos e 
              LEFT JOIN tipos_equipamento te ON e.tipo_equipamento_id = te.id 
              LEFT JOIN escolas esc ON e.escola_id = esc.id 
              ORDER BY e.numero_patrimonio";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $equipamentos = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $equipamentos[] = $row;
    }
    
    echo json_encode($equipamentos);
}

function getEscolas($db) {
    $query = "SELECT * FROM escolas ORDER BY nome";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $escolas = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $escolas[] = $row;
    }
    
    echo json_encode($escolas);
}

function createEquipamento($db) {
    $data = [
        'numero_patrimonio' => $_POST['numero_patrimonio'],
        'tipo_equipamento_id' => $_POST['tipo_equipamento'],
        'marca' => $_POST['marca'] ?? '',
        'modelo' => $_POST['modelo'] ?? '',
        'escola_id' => $_POST['localizacao'],
        'localizacao' => $_POST['localizacao_detalhe'] ?? '',
        'responsavel' => $_POST['responsavel'] ?? '',
        'valor' => $_POST['valor'] ?? 0,
        'data_aquisicao' => $_POST['data_aquisicao'] ?? null,
        'especificacoes' => $_POST['especificacoes'] ?? '',
        'observacoes' => $_POST['observacoes'] ?? '',
        'status' => $_POST['status']
    ];
    
    $query = "INSERT INTO equipamentos 
              (numero_patrimonio, tipo_equipamento_id, marca, modelo, escola_id, localizacao, responsavel, valor, data_aquisicao, especificacoes, observacoes, status) 
              VALUES 
              (:numero_patrimonio, :tipo_equipamento_id, :marca, :modelo, :escola_id, :localizacao, :responsavel, :valor, :data_aquisicao, :especificacoes, :observacoes, :status)";
    
    $stmt = $db->prepare($query);
    
    if ($stmt->execute($data)) {
        echo json_encode(['success' => true, 'message' => 'Equipamento criado com sucesso']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao criar equipamento']);
    }
}

function deleteEquipamento($db) {
    $id = $_GET['id'];
    
    $query = "DELETE FROM equipamentos WHERE id = :id";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute(['id' => $id])) {
        echo json_encode(['success' => true, 'message' => 'Equipamento excluído com sucesso']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao excluir equipamento']);
    }
}
?>