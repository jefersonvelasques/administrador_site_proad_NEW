<?php
require_once 'config.php';
verificarLogin();

header('Content-Type: application/json; charset=UTF-8');

$pdo = conectarDB();

try {
    $stmt = $pdo->prepare("SELECT id, codigo, titulo FROM codigo_restricao_gestao ORDER BY codigo ASC");
    $stmt->execute();
    $codigos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $codigos
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>

