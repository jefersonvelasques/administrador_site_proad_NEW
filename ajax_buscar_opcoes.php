<?php
require_once 'config.php';

// Verificar se está sendo chamado via AJAX
if (!isset($_GET['tipo'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Parâmetro tipo é obrigatório']);
    exit;
}

// Verificar login apenas se necessário (pode ser chamado de páginas públicas)
if (session_status() == PHP_SESSION_ACTIVE && isset($_SESSION['usuario_id'])) {
    // Usuário logado, continuar
} else {
    // Para páginas públicas, não verificar login
}

header('Content-Type: application/json; charset=UTF-8');

$tipo = $_GET['tipo'] ?? '';

try {
    // Conectar ao banco de dados
    $pdo = conectarDB();
    switch ($tipo) {
        case 'unidade_gestora':
            $stmt = $pdo->prepare("SELECT id, nome FROM unidade_gestora WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'situacao':
            $stmt = $pdo->prepare("SELECT id, nome FROM situacao WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'coordenacao':
            $stmt = $pdo->prepare("SELECT id, nome FROM coordenacao WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'executante':
            $stmt = $pdo->prepare("SELECT id, nome FROM executante WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'tipo_aplicacao':
            $stmt = $pdo->prepare("SELECT id, nome FROM tipo_aplicacao WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'plataforma':
            $stmt = $pdo->prepare("SELECT id, nome FROM plataforma WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'tipo_comunicacao':
            $stmt = $pdo->prepare("SELECT id, nome FROM tipo_comunicacao WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'emitente':
            $stmt = $pdo->prepare("SELECT id, nome FROM emitente WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        default:
            throw new Exception('Tipo inválido');
    }
    
    echo json_encode([
        'success' => true,
        'data' => $opcoes
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
