<?php
require_once 'config.php';
verificarLogin();

header('Content-Type: application/json');

$ted_id = intval($_GET['ted_id'] ?? 0);
$tipo = $_GET['tipo'] ?? '';

if ($ted_id <= 0 || empty($tipo)) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

try {
    $pdo = conectarDB();
    
    // Buscar RCO existente
    $stmt = $pdo->prepare("SELECT * FROM rco WHERE ted_id = ? AND tipo = ? ORDER BY data_atualizacao DESC LIMIT 1");
    $stmt->execute([$ted_id, $tipo]);
    $rco = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($rco) {
        // Buscar anexos da tabela rco_anexos
        $stmt_anexos = $pdo->prepare("SELECT id, nome_original, nome_arquivo, tamanho, extensao, data_upload FROM rco_anexos WHERE rco_id = ? AND ativo = 1 ORDER BY data_upload ASC");
        $stmt_anexos->execute([$rco['id']]);
        $anexos = $stmt_anexos->fetchAll(PDO::FETCH_ASSOC);
        
        $rco['anexos'] = $anexos;
        
        echo json_encode(['success' => true, 'data' => $rco]);
    } else {
        echo json_encode(['success' => true, 'data' => null]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao buscar RCO: ' . $e->getMessage()]);
}
?>
