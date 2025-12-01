<?php
require_once 'config.php';
verificarLogin();

header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $pdo = conectarDB();
    
    // Buscar dados do TED concedido
    $stmt = $pdo->prepare("SELECT * FROM teds_concedidos WHERE id = ?");
    $stmt->execute([$id]);
    $ted = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ted) {
        echo json_encode(['success' => false, 'message' => 'TED não encontrado']);
        exit;
    }
    
    echo json_encode(['success' => true, 'data' => $ted]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao buscar TED: ' . $e->getMessage()]);
}
?>
