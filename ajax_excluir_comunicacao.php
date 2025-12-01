<?php
header('Content-Type: application/json; charset=utf-8');

// Desabilitar exibição de erros para produção
error_reporting(0);
ini_set('display_errors', 0);

// Incluir arquivo de configuração
require_once 'config.php';

try {
    // Verificar se o ID foi enviado
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        throw new Exception('ID da comunicação não fornecido');
    }
    
    $id = intval($_POST['id']);
    
    $pdo = conectarDB();
    
    // Buscar dados da comunicação para verificar se existe arquivo
    $stmt = $pdo->prepare("SELECT linkdoc FROM com_oficial WHERE id = ?");
    $stmt->execute([$id]);
    $comunicacao = $stmt->fetch();
    
    if (!$comunicacao) {
        throw new Exception('Comunicação não encontrada');
    }
    
    // Excluir arquivo se existir
    if ($comunicacao['linkdoc'] && file_exists('anexos_comunicação/' . $comunicacao['linkdoc'])) {
        unlink('anexos_comunicação/' . $comunicacao['linkdoc']);
    }
    
    // Excluir registro do banco
    $stmt = $pdo->prepare("DELETE FROM com_oficial WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Comunicação oficial excluída com sucesso'
        ], JSON_UNESCAPED_UNICODE);
    } else {
        throw new Exception('Erro ao excluir comunicação oficial');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
