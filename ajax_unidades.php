<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

try {
    $pdo = conectarDB();
    
    $stmt = $pdo->query("SELECT id, nome FROM unidades WHERE ativo = 1 ORDER BY nome");
    $unidades = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $unidades
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
