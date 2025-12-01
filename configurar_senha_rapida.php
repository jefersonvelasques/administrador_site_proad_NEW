<?php
require_once "config.php";

// Verificar se está logado e é administrador
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["usuario_nivel"] !== "Administrador") {
    header("Location: principal.php");
    exit;
}

$sucesso = '';
$erro = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'configurar_senha') {
    $novaSenha = trim($_POST['senha_aplicativo'] ?? '');
    
    if (empty($novaSenha)) {
        $erro = 'Senha de aplicativo é obrigatória';
    } else {
        try {
            // Salvar senha no arquivo
            $resultado = file_put_contents('senha_aplicativo_administrador_site_proad_gmail.txt', $novaSenha);
            
            if ($resultado === false) {
                $erro = 'Erro ao salvar senha de aplicativo no arquivo';
            } else {
                // Atualizar configuração SMTP no banco
                $pdo = conectarDB();
                
                // Desativar configurações anteriores
                $stmt = $pdo->prepare("UPDATE configuracoes_smtp SET ativo = 0");
                $stmt->execute();
                
                // Inserir nova configuração com senha atualizada
                $stmt = $pdo->prepare("INSERT INTO configuracoes_smtp (host, port, username, password, encryption, from_email, from_name, ativo) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
                $stmt->execute([
                    'smtp.gmail.com',
                    587,
                    'jeferson.rodrigues@ifms.edu.br',
                    $novaSenha,
                    'tls',
                    'jeferson.rodrigues@ifms.edu.br',
                    'SISPROAD - IFMS'
                ]);
                
                $sucesso = 'Senha de aplicativo configurada com sucesso!';
            }
        } catch (Exception $e) {
            $erro = 'Erro ao salvar configuração: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuração Rápida - SISPROAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .config-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            margin: 20px auto;
            max-width: 600px;
            overflow: hidden;
        }
        
        .config-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .config-content {
            padding: 40px;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
        
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .steps {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 4px solid #667eea;
        }
        
        .step {
            margin-bottom: 15px;
            padding: 10px;
            background: white;
            border-radius: 8px;
            border-left: 3px solid #28a745;
        }
        
        .step-number {
            background: #28a745;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="config-container">
            <div class="config-header">
                <h2><i class="fas fa-tools me-2"></i>Configuração Rápida de E-mail</h2>
                <p class="mb-0">Configure a senha de aplicativo do Google para resolver o problema de envio</p>
            </div>
            
            <div class="config-content">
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
                <?php endif; ?>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Problema Identificado:</strong> A senha de aplicativo do Google está incorreta ou expirada. 
                    Siga os passos abaixo para gerar uma nova senha.
                </div>
                
                <div class="steps">
                    <h5><i class="fas fa-list-ol me-2"></i>Passos para Resolver:</h5>
                    
                    <div class="step">
                        <span class="step-number">1</span>
                        <strong>Acesse sua conta Google:</strong>
                        <a href="https://myaccount.google.com/security" target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                            <i class="fas fa-external-link-alt me-1"></i>Abrir Google
                        </a>
                    </div>
                    
                    <div class="step">
                        <span class="step-number">2</span>
                        <strong>Vá para "Verificação em duas etapas"</strong>
                    </div>
                    
                    <div class="step">
                        <span class="step-number">3</span>
                        <strong>Role até "Senhas de aplicativo" e clique</strong>
                    </div>
                    
                    <div class="step">
                        <span class="step-number">4</span>
                        <strong>Selecione "E-mail" e "Outro (nome personalizado)"</strong>
                    </div>
                    
                    <div class="step">
                        <span class="step-number">5</span>
                        <strong>Digite: "SISPROAD - Sistema"</strong>
                    </div>
                    
                    <div class="step">
                        <span class="step-number">6</span>
                        <strong>Clique em "Gerar" e copie a senha de 16 caracteres</strong>
                    </div>
                </div>
                
                <form method="POST">
                    <input type="hidden" name="action" value="configurar_senha">
                    
                    <div class="mb-3">
                        <label for="senha_aplicativo" class="form-label">
                            <i class="fas fa-key me-2"></i>Cole aqui a nova senha de aplicativo:
                        </label>
                        <input type="text" class="form-control" id="senha_aplicativo" name="senha_aplicativo" 
                               placeholder="xxxx xxxx xxxx xxxx" required>
                        <small class="form-text text-muted">
                            Formato: 16 caracteres com 3 espaços (exemplo: abcd efgh ijkl mnop)
                        </small>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-custom">
                            <i class="fas fa-save me-2"></i>Salvar Nova Senha de Aplicativo
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-4">
                    <a href="diagnostico_smtp.php" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-search me-2"></i>Ver Diagnóstico Completo
                    </a>
                    <a href="configurar_smtp.php" class="btn btn-outline-secondary">
                        <i class="fas fa-cog me-2"></i>Configurações SMTP
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
