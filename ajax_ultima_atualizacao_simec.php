<?php
header('Content-Type: application/json; charset=utf-8');

// Desabilitar exibição de erros para produção
error_reporting(0);
ini_set('display_errors', 0);

try {
    require_once 'config.php';
    
    $pdo = conectarDB();
    
    // Verificar se a tabela de log existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'log_atualizacao_simec'");
    if ($stmt->rowCount() == 0) {
        echo json_encode([
            'success' => true,
            'data' => null,
            'message' => 'Tabela de log não existe ainda'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Buscar a última atualização
    $stmt = $pdo->query("
        SELECT 
            data_atualizacao,
            total_processados,
            total_atualizados,
            arquivo,
            created_at
        FROM log_atualizacao_simec 
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    
    $ultimaAtualizacao = $stmt->fetch();
    
    if ($ultimaAtualizacao) {
        // Formatar data para exibição
        $dataFormatada = date('d/m/Y H:i', strtotime($ultimaAtualizacao['data_atualizacao']));
        
        echo json_encode([
            'success' => true,
            'data' => [
                'data_atualizacao' => $dataFormatada,
                'total_processados' => $ultimaAtualizacao['total_processados'],
                'total_atualizados' => $ultimaAtualizacao['total_atualizados'],
                'arquivo' => $ultimaAtualizacao['arquivo'],
                'created_at' => $ultimaAtualizacao['created_at']
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            'success' => true,
            'data' => null,
            'message' => 'Nenhuma atualização SIMEC encontrada'
        ], JSON_UNESCAPED_UNICODE);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar dados da última atualização: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
