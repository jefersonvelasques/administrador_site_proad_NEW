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
$configuracao = null;

try {
    $pdo = conectarDB();
    
    // Buscar configuração atual
    $stmt = $pdo->prepare("SELECT * FROM configuracoes_smtp WHERE ativo = 1 ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $configuracao = $stmt->fetch(PDO::FETCH_ASSOC);
    
        // Se não existir configuração, criar uma padrão
        if (!$configuracao) {
            // Ler senha de aplicativo do arquivo
            $senhaApp = '';
            if (file_exists('senha_aplicativo_administrador_site_proad_gmail.txt')) {
                $senhaApp = trim(file_get_contents('senha_aplicativo_administrador_site_proad_gmail.txt'));
            }
            
            $stmt = $pdo->prepare("INSERT INTO configuracoes_smtp (host, port, username, password, encryption, from_email, from_name) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                'smtp.gmail.com',
                587,
                'jeferson.rodrigues@ifms.edu.br',
                $senhaApp,
                'tls',
                'jeferson.rodrigues@ifms.edu.br',
                'SISPROAD - IFMS'
            ]);
        
        // Buscar novamente
        $stmt = $pdo->prepare("SELECT * FROM configuracoes_smtp WHERE ativo = 1 ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $configuracao = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
} catch (Exception $e) {
    $erro = "Erro ao conectar com o banco de dados: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações SMTP - SISPROAD</title>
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
            max-width: 800px;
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
        
        .info-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 4px solid #667eea;
        }
        
        .info-card h5 {
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .info-card p {
            color: #666;
            margin-bottom: 10px;
        }
        
        .test-section {
            background: #e8f5e8;
            border-radius: 15px;
            padding: 25px;
            margin-top: 30px;
            border-left: 4px solid #28a745;
        }
        
        .test-section h5 {
            color: #28a745;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="config-container">
            <div class="config-header">
                <h2><i class="fas fa-envelope me-2"></i>Configurações SMTP</h2>
                <p class="mb-0">Configure o servidor de email para envio de notificações</p>
            </div>
            
            <div class="config-content">
                <?php if ($erro): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>⚠️ Problema de Autenticação Detectado!</strong> O sistema não consegue enviar e-mails devido a problemas de autenticação SMTP. 
                    <a href="configurar_senha_rapida.php" class="btn btn-sm btn-outline-danger ms-2">
                        <i class="fas fa-tools me-1"></i>Resolver Agora
                    </a>
                </div>
                
                <?php if ($sucesso): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Informações sobre Google Workspace -->
                <div class="info-card">
                    <h5><i class="fas fa-info-circle me-2"></i>Configuração Google Workspace</h5>
                    <p><strong>Servidor SMTP:</strong> smtp.gmail.com</p>
                    <p><strong>Porta:</strong> 587 (TLS) ou 465 (SSL)</p>
                    <p><strong>Criptografia:</strong> TLS (Recomendado)</p>
                    <p><strong>Email padrão:</strong> jeferson.rodrigues@ifms.edu.br</p>
                    <p><strong>Importante:</strong> Para usar senha de aplicativo, ative a verificação em duas etapas no Google e gere uma senha específica para aplicativos.</p>
                    <div class="mt-3">
                        <a href="instrucoes_senha_aplicativo.php" class="btn btn-outline-primary">
                            <i class="fas fa-question-circle me-2"></i>Como Configurar Senha de Aplicativo
                        </a>
                    </div>
                </div>
                
                <!-- Formulário de Configuração -->
                <form id="formConfigurarSmtp">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="host" class="form-label">Servidor SMTP</label>
                                <input type="text" class="form-control" id="host" name="host" value="<?php echo htmlspecialchars($configuracao['host'] ?? 'smtp.gmail.com', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="port" class="form-label">Porta</label>
                                <input type="number" class="form-control" id="port" name="port" value="<?php echo htmlspecialchars($configuracao['port'] ?? '587', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label">Email de Usuário</label>
                                <input type="email" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($configuracao['username'] ?? 'jeferson.rodrigues@ifms.edu.br', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Senha de Aplicativo</label>
                                <input type="password" class="form-control" id="password" name="password" value="<?php echo htmlspecialchars($configuracao['password'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Digite a senha de aplicativo do Google">
                                <small class="form-text text-muted">Use a senha de aplicativo do Google, não a senha normal da conta.</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="encryption" class="form-label">Criptografia</label>
                                <select class="form-control" id="encryption" name="encryption" required>
                                    <option value="tls" <?php echo ($configuracao['encryption'] ?? 'tls') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                                    <option value="ssl" <?php echo ($configuracao['encryption'] ?? '') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                    <option value="none" <?php echo ($configuracao['encryption'] ?? '') === 'none' ? 'selected' : ''; ?>>Nenhuma</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="from_name" class="form-label">Nome do Remetente</label>
                                <input type="text" class="form-control" id="from_name" name="from_name" value="<?php echo htmlspecialchars($configuracao['from_name'] ?? 'SISPROAD - IFMS', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="from_email" class="form-label">Email do Remetente</label>
                        <input type="email" class="form-control" id="from_email" name="from_email" value="<?php echo htmlspecialchars($configuracao['from_email'] ?? 'jeferson.rodrigues@ifms.edu.br', ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-custom">
                            <i class="fas fa-save me-2"></i>Salvar Configurações
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="testarSmtp()">
                            <i class="fas fa-paper-plane me-2"></i>Testar Conexão
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="voltarPrincipal()">
                            <i class="fas fa-arrow-left me-2"></i>Voltar
                        </button>
                    </div>
                </form>
                
                <!-- Seção de Teste -->
                <div class="test-section">
                    <h5><i class="fas fa-vial me-2"></i>Teste de Conexão SMTP</h5>
                    <p>Use esta seção para testar se as configurações estão funcionando corretamente.</p>
                    <div id="resultado-teste" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function voltarPrincipal() {
            if (window.parent && window.parent !== window) {
                window.parent.location.href = "principal.php";
            } else {
                window.location.href = "principal.php";
            }
        }
        
        function testarSmtp() {
            const formData = new FormData(document.getElementById('formConfigurarSmtp'));
            formData.append('action', 'testar_smtp');
            
            const resultadoDiv = document.getElementById('resultado-teste');
            resultadoDiv.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin me-2"></i>Testando conexão...</div>';
            
            $.ajax({
                url: 'ajax_smtp.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        resultadoDiv.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>' + response.message + '</div>';
                    } else {
                        resultadoDiv.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>' + response.message + '</div>';
                    }
                },
                error: function() {
                    resultadoDiv.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>Erro ao testar conexão SMTP.</div>';
                }
            });
        }
        
        $(document).ready(function() {
            // Formulário de configuração SMTP
            $("#formConfigurarSmtp").on("submit", function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                formData.append("action", "salvar_configuracao");
                
                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.html();
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Salvando...');
                
                $.ajax({
                    url: "ajax_smtp.php",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            alert("✅ " + response.message);
                        } else {
                            alert("❌ " + response.message);
                        }
                    },
                    error: function() {
                        alert("❌ Erro ao salvar configurações. Tente novamente.");
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });
            });
        });
    </script>
</body>
</html>
