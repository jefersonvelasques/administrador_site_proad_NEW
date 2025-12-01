<?php
require_once 'config.php';
verificarLogin();

header('Content-Type: application/json; charset=UTF-8');

try {
    $pdo = conectarDB();
    
    // Parâmetros do DataTables
    $draw = intval($_POST['draw'] ?? 1);
    $start = intval($_POST['start'] ?? 0);
    $length = intval($_POST['length'] ?? 10);
    $searchValue = $_POST['search']['value'] ?? '';
    $orderColumn = intval($_POST['order'][0]['column'] ?? 0);
    $orderDir = $_POST['order'][0]['dir'] ?? 'ASC';
    
    // Colunas da tabela (sem anexo na ordenação)
    $columns = ['id', 'documento_SIAFI', 'codigo_restricao', 'detalhamento', 'data_restricao', 'pendente', 'data_registro'];
    // Se a coluna ordenada for anexos (índice 7), usar id como fallback
    if ($orderColumn >= count($columns)) {
        $orderColumn = 0; // Usar id como padrão
    }
    $orderBy = $columns[$orderColumn] . ' ' . $orderDir;
    
    // Filtro de pendente
    $filtroPendente = $_POST['filtro_pendente'] ?? '';
    
    // Query base com JOIN para buscar título do código
    $query = "SELECT r.*, crg.titulo as titulo_codigo 
              FROM restricao r 
              LEFT JOIN codigo_restricao_gestao crg ON r.codigo_restricao = crg.codigo 
              WHERE 1=1";
    $countQuery = "SELECT COUNT(*) as total FROM restricao WHERE 1=1";
    
    // Aplicar filtro de pendente
    if (!empty($filtroPendente) && ($filtroPendente === 'SIM' || $filtroPendente === 'NÃO')) {
        $query .= " AND r.pendente = :filtro_pendente";
        $countQuery .= " AND pendente = :filtro_pendente";
    }
    
    // Filtro de busca
    if (!empty($searchValue)) {
        $query .= " AND (r.documento_SIAFI LIKE :search OR r.detalhamento LIKE :search OR crg.titulo LIKE :search)";
        $countQuery .= " AND (documento_SIAFI LIKE :search OR detalhamento LIKE :search)";
    }
    
    // Contar total de registros
    $stmt = $pdo->prepare($countQuery);
    if (!empty($filtroPendente) && ($filtroPendente === 'SIM' || $filtroPendente === 'NÃO')) {
        $stmt->bindValue(':filtro_pendente', $filtroPendente);
    }
    if (!empty($searchValue)) {
        $stmt->bindValue(':search', '%' . $searchValue . '%');
    }
    $stmt->execute();
    $totalRecords = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Query com paginação e ordenação
    $query .= " ORDER BY r.$orderBy LIMIT :start, :length";
    
    $stmt = $pdo->prepare($query);
    if (!empty($filtroPendente) && ($filtroPendente === 'SIM' || $filtroPendente === 'NÃO')) {
        $stmt->bindValue(':filtro_pendente', $filtroPendente);
    }
    if (!empty($searchValue)) {
        $stmt->bindValue(':search', '%' . $searchValue . '%');
    }
    $stmt->bindValue(':start', $start, PDO::PARAM_INT);
    $stmt->bindValue(':length', $length, PDO::PARAM_INT);
    $stmt->execute();
    
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Formatar dados para DataTable
    $formattedData = [];
    foreach ($data as $row) {
        // Formatar data
        $data_restricao = !empty($row['data_restricao']) ? date('d/m/Y', strtotime($row['data_restricao'])) : '';
        $data_registro = !empty($row['data_registro']) ? date('d/m/Y', strtotime($row['data_registro'])) : '';
        $data_resolucao = !empty($row['data_resolucao']) ? date('d/m/Y', strtotime($row['data_resolucao'])) : '';
        
        // Badge de pendente com cor
        $pendente_badge = '';
        if ($row['pendente'] === 'SIM') {
            $pendente_badge = '<span class="badge bg-danger">SIM</span>';
        } else {
            $pendente_badge = '<span class="badge bg-success">NÃO</span>';
        }
        
        // Processar anexos para remover duplicatas
        $anexos_processed = '';
        if (!empty($row['anexo'])) {
            $anexos_decoded = json_decode($row['anexo'], true);
            if (is_array($anexos_decoded)) {
                // Remover duplicatas e valores vazios
                $anexos_decoded = array_filter($anexos_decoded, function($anexo) {
                    return !empty($anexo) && trim($anexo) !== '';
                });
                $anexos_decoded = array_values(array_unique($anexos_decoded));
                $anexos_processed = json_encode($anexos_decoded, JSON_UNESCAPED_UNICODE);
            } else {
                // Se não for array, manter como está
                $anexos_processed = $row['anexo'];
            }
        }
        
        $formattedData[] = [
            'id' => $row['id'],
            'documento_SIAFI' => htmlspecialchars($row['documento_SIAFI']),
            'codigo_restricao' => $row['codigo_restricao'],
            'titulo_codigo' => htmlspecialchars($row['titulo_codigo'] ?? ''),
            'detalhamento' => htmlspecialchars($row['detalhamento']),
            'data_restricao' => $data_restricao,
            'pendente' => $pendente_badge,
            'pendente_valor' => $row['pendente'], // Valor bruto para verificação
            'data_registro' => $data_registro,
            'anexos' => $anexos_processed,
            'data_resolucao' => $data_resolucao,
            'resolucao_restricao' => htmlspecialchars($row['resolucao_restricao'] ?? '', ENT_QUOTES, 'UTF-8')
        ];
    }
    
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => $totalRecords,
        'recordsFiltered' => $totalRecords,
        'data' => $formattedData
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'draw' => $draw ?? 1,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>

