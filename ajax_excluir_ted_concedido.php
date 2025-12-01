<?php
require_once 'config.php';
verificarPermissao('excluir', 'ted_concedidos');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $pdo = conectarDB();
    
    // Buscar TED para obter nomes dos arquivos
    $stmt = $pdo->prepare("SELECT plano_trabalho_aprovado, termo_aprovado FROM teds_concedidos WHERE id = ?");
    $stmt->execute([$id]);
    $ted = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ted) {
        echo json_encode(['success' => false, 'message' => 'TED não encontrado']);
        exit;
    }
    
    // Excluir TED do banco
    $stmt = $pdo->prepare("DELETE FROM teds_concedidos WHERE id = ?");
    $result = $stmt->execute([$id]);
    
    if ($result) {
        // Excluir arquivos físicos se existirem
        $anexos_dir = 'anexos_teds_concedidos';
        
        if ($ted['plano_trabalho_aprovado'] && file_exists($anexos_dir . '/' . $ted['plano_trabalho_aprovado'])) {
            unlink($anexos_dir . '/' . $ted['plano_trabalho_aprovado']);
        }
        
        if ($ted['termo_aprovado'] && file_exists($anexos_dir . '/' . $ted['termo_aprovado'])) {
            unlink($anexos_dir . '/' . $ted['termo_aprovado']);
        }
        
        echo json_encode(['success' => true, 'message' => 'TED excluído com sucesso']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao excluir TED']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}
?>