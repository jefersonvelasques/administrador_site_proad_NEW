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
    
    // Buscar dados da comunicação
    $stmt = $pdo->prepare("
        SELECT 
            id, numero, tipo, emitente, publicacao, assunto, 
            linkdoc, linkredirect
        FROM com_oficial 
        WHERE id = ?
    ");
    
    $stmt->execute([$id]);
    $comunicacao = $stmt->fetch();
    
    if (!$comunicacao) {
        throw new Exception('Comunicação não encontrada');
    }
    
    // Formatar dados para exibição
    $dados = [
        'id' => $comunicacao['id'],
        'numero' => $comunicacao['numero'],
        'tipo' => $comunicacao['tipo'],
        'emitente' => $comunicacao['emitente'],
        'publicacao' => $comunicacao['publicacao'] ? date('d/m/Y', strtotime($comunicacao['publicacao'])) : 'Não informado',
        'assunto' => $comunicacao['assunto'],
        'linkdoc' => $comunicacao['linkdoc'] ?: 'Não informado',
        'linkredirect' => $comunicacao['linkredirect'] ?: 'Não informado',
        'data_atualizacao' => 'Não informado' // Campo não existe na tabela
    ];
    
    echo json_encode([
        'success' => true,
        'data' => $dados
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
