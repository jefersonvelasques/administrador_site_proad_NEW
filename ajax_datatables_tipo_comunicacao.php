<?php
require_once 'config.php';

header('Content-Type: application/json');

try {
    $pdo = conectarDB();
    
    // Parâmetros do DataTables
    $draw = intval($_POST['draw']);
    $start = intval($_POST['start']);
    $length = intval($_POST['length']);
    $searchValue = $_POST['search']['value'];
    $orderColumn = intval($_POST['order'][0]['column']);
    $orderDir = $_POST['order'][0]['dir'];
    
    // Colunas da tabela
    $columns = ['id', 'nome', 'ativo', 'data_criacao'];
    $orderBy = $columns[$orderColumn] . ' ' . $orderDir;
    
    // Query base
    $query = "SELECT id, nome, ativo, data_criacao FROM tipo_comunicacao WHERE 1=1";
    $countQuery = "SELECT COUNT(*) as total FROM tipo_comunicacao WHERE 1=1";
    
    // Filtro de busca
    if (!empty($searchValue)) {
        $query .= " AND (nome LIKE :search)";
        $countQuery .= " AND (nome LIKE :search)";
    }
    
    // Contar total de registros
    $stmt = $pdo->prepare($countQuery);
    if (!empty($searchValue)) {
        $stmt->bindValue(':search', '%' . $searchValue . '%');
    }
    $stmt->execute();
    $totalRecords = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Query com paginação e ordenação
    $query .= " ORDER BY $orderBy LIMIT :start, :length";
    
    $stmt = $pdo->prepare($query);
    if (!empty($searchValue)) {
        $stmt->bindValue(':search', '%' . $searchValue . '%');
    }
    $stmt->bindValue(':start', $start, PDO::PARAM_INT);
    $stmt->bindValue(':length', $length, PDO::PARAM_INT);
    $stmt->execute();
    
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => $totalRecords,
        'recordsFiltered' => $totalRecords,
        'data' => $data
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'draw' => $draw ?? 0,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => $e->getMessage()
    ]);
}
?>