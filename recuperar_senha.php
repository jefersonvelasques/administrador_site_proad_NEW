<?php
require_once "config.php";

$token = $_GET['token'] ?? '';
$erro = '';
$sucesso = '';
$tokenValido = false;
$usuario = null;

if (empty($token)) {
    $erro = 'Token inválido ou expirado.';
} else {
    try {
        $pdo = conectarDB();
        
        // Verificar se o token é válido
        $stmt = $pdo->prepare("
            SELECT t.*, u.nome, u.email 
            FROM tokens_recuperacao t 
            JOIN usuarios u ON t.usuario_id = u.id 
            WHERE t.token = ? 
            AND t.expirado = 0 
            AND t.usado = 0 
            AND t.expires_at > NOW()
        ");
        $stmt->execute([$token]);
        $tokenData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($tokenData) {
            $tokenValido = true;
            $usuario = $tokenData;
        } else {
            $erro = 'Token inválido, expirado ou já utilizado.';
        }
        
    } catch (Exception $e) {
        $erro = 'Erro ao verificar token: ' . $e->getMessage();
    }
}

// Processar alteração de senha
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenValido) {
    $novaSenha = trim($_POST['nova_senha'] ?? '');
    $confirmarSenha = trim($_POST['confirmar_senha'] ?? '');
    
    if (empty($novaSenha) || empty($confirmarSenha)) {
        $erro = 'Todos os campos são obrigatórios.';
    } elseif ($novaSenha !== $confirmarSenha) {
        $erro = 'As senhas não coincidem.';
    } elseif (strlen($novaSenha) < 6) {
        $erro = 'A nova senha deve ter pelo menos 6 caracteres.';
    } else {
        try {
            $pdo = conectarDB();
            
            // Criptografar nova senha
            $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
            
            // Atualizar senha do usuário
            $stmt = $pdo->prepare("UPDATE usuarios SET senha = ?, primeiro_login = 0, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$senhaHash, $usuario['usuario_id']]);
            
            // Marcar token como usado
            $stmt = $pdo->prepare("UPDATE tokens_recuperacao SET usado = 1 WHERE token = ?");
            $stmt->execute([$token]);
            
            $sucesso = 'Senha alterada com sucesso! Você pode fazer login agora.';
            $tokenValido = false; // Impedir nova alteração
            
        } catch (Exception $e) {
            $erro = 'Erro ao alterar senha: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha - SISPROAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .recovery-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            margin: 50px auto;
            max-width: 500px;
            overflow: hidden;
        }
        
        .recovery-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .recovery-content {
            padding: 40px;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }
        
        .btn-recovery {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-recovery:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-secondary {
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .user-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .user-info h5 {
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .user-info p {
            color: #666;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="recovery-container">
            <div class="recovery-header">
                <h2><i class="fas fa-key me-2"></i>Recuperar Senha</h2>
                <p class="mb-0">SISPROAD - Sistema de Administração</p>
            </div>
            
            <div class="recovery-content">
                <?php if ($erro): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($sucesso): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <div class="text-center mt-4">
                        <a href="login.php" class="btn btn-recovery">
                            <i class="fas fa-sign-in-alt me-2"></i>Fazer Login
                        </a>
                    </div>
                <?php elseif ($tokenValido): ?>
                    <div class="user-info">
                        <h5><i class="fas fa-user me-2"></i>Olá, <?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?>!</h5>
                        <p>Email: <?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="nova_senha" class="form-label">Nova Senha</label>
                            <input type="password" class="form-control" id="nova_senha" name="nova_senha" required minlength="6" placeholder="Digite sua nova senha">
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirmar_senha" class="form-label">Confirmar Nova Senha</label>
                            <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" required minlength="6" placeholder="Confirme sua nova senha">
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Importante:</strong> A senha deve ter pelo menos 6 caracteres.
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-recovery">
                                <i class="fas fa-save me-2"></i>Alterar Senha
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Token Inválido</h4>
                        <p class="text-muted">Este link de recuperação não é válido ou expirou.</p>
                        <a href="login.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Voltar ao Login
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validação em tempo real
        document.addEventListener('DOMContentLoaded', function() {
            const novaSenha = document.getElementById('nova_senha');
            const confirmarSenha = document.getElementById('confirmar_senha');
            
            if (novaSenha && confirmarSenha) {
                function validarSenhas() {
                    if (novaSenha.value && confirmarSenha.value) {
                        if (novaSenha.value !== confirmarSenha.value) {
                            confirmarSenha.setCustomValidity('As senhas não coincidem');
                        } else {
                            confirmarSenha.setCustomValidity('');
                        }
                    }
                }
                
                novaSenha.addEventListener('input', validarSenhas);
                confirmarSenha.addEventListener('input', validarSenhas);
            }
        });
    </script>
</body>
</html>
