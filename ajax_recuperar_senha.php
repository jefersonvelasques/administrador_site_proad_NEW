<?php
require_once "config.php";
require_once "EmailManager.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'solicitar_recuperacao') {
    $email = trim($_POST['email'] ?? '');
    
    // Validações
    if (empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Email é obrigatório']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Email inválido']);
        exit;
    }
    
    try {
        $pdo = conectarDB();
        
        // Verificar se o email existe
        $stmt = $pdo->prepare("SELECT id, nome, email FROM usuarios WHERE email = ? AND ativo = 1");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$usuario) {
            echo json_encode(['success' => false, 'message' => 'Email não encontrado no sistema']);
            exit;
        }
        
        // Gerar token único
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Invalidar tokens anteriores do usuário
        $stmt = $pdo->prepare("UPDATE tokens_recuperacao SET expirado = 1 WHERE usuario_id = ? AND expirado = 0");
        $stmt->execute([$usuario['id']]);
        
        // Inserir novo token
        $stmt = $pdo->prepare("INSERT INTO tokens_recuperacao (usuario_id, token, email, expires_at) VALUES (?, ?, ?, ?)");
        $stmt->execute([$usuario['id'], $token, $email, $expiresAt]);
        
        // Enviar email
        if (EmailManager::enviarEmailRecuperacao($email, $usuario['nome'], $token)) {
            echo json_encode([
                'success' => true, 
                'message' => 'Email de recuperação enviado! Verifique sua caixa de entrada e spam.'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erro ao enviar email']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao processar solicitação: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Ação inválida']);
}
?>
