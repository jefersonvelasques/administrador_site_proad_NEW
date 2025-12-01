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
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuração de Senha de Aplicativo - SISPROAD</title>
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
            max-width: 1000px;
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
        
        .step-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 4px solid #667eea;
        }
        
        .step-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            float: left;
        }
        
        .step-content {
            margin-left: 55px;
        }
        
        .step-content h5 {
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        
        .alert-info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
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
        
        .code-block {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
        }
        
        .screenshot {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="config-container">
            <div class="config-header">
                <h2><i class="fas fa-key me-2"></i>Configuração de Senha de Aplicativo</h2>
                <p class="mb-0">Configure a senha de aplicativo do Google para envio de e-mails</p>
            </div>
            
            <div class="config-content">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Importante:</strong> Para o envio de e-mails funcionar corretamente, você precisa configurar uma senha de aplicativo do Google. A senha normal da conta não funcionará por questões de segurança.
                </div>
                
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h5>Acesse sua Conta Google</h5>
                        <p>Acesse <a href="https://myaccount.google.com/" target="_blank">https://myaccount.google.com/</a> e faça login com sua conta <strong>jeferson.rodrigues@ifms.edu.br</strong></p>
                    </div>
                </div>
                
                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h5>Ative a Verificação em Duas Etapas</h5>
                        <p>Se ainda não estiver ativada:</p>
                        <ul>
                            <li>Vá para <strong>Segurança</strong> no menu lateral</li>
                            <li>Clique em <strong>Verificação em duas etapas</strong></li>
                            <li>Siga as instruções para ativar</li>
                        </ul>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            A verificação em duas etapas é obrigatória para gerar senhas de aplicativo.
                        </div>
                    </div>
                </div>
                
                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h5>Gere uma Senha de Aplicativo</h5>
                        <p>Após ativar a verificação em duas etapas:</p>
                        <ul>
                            <li>Vá para <strong>Segurança</strong> → <strong>Verificação em duas etapas</strong></li>
                            <li>Role até <strong>Senhas de aplicativo</strong></li>
                            <li>Clique em <strong>Senhas de aplicativo</strong></li>
                            <li>Selecione <strong>E-mail</strong> e <strong>Outro (nome personalizado)</strong></li>
                            <li>Digite: <strong>SISPROAD - Sistema</strong></li>
                            <li>Clique em <strong>Gerar</strong></li>
                        </ul>
                    </div>
                </div>
                
                <div class="step-card">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h5>Copie a Senha Gerada</h5>
                        <p>O Google irá gerar uma senha de 16 caracteres no formato:</p>
                        <div class="code-block">xxxx xxxx xxxx xxxx</div>
                        <p><strong>Copie esta senha completa</strong> (incluindo os espaços) e cole no campo abaixo.</p>
                    </div>
                </div>
                
                <div class="step-card">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h5>Configure no Sistema</h5>
                        <form id="formSenhaApp">
                            <div class="mb-3">
                                <label for="senha_aplicativo" class="form-label">Senha de Aplicativo do Google</label>
                                <input type="text" class="form-control" id="senha_aplicativo" name="senha_aplicativo" 
                                       placeholder="Cole aqui a senha de 16 caracteres gerada pelo Google" required>
                                <small class="form-text text-muted">Formato: xxxx xxxx xxxx xxxx (com espaços)</small>
                            </div>
                            <button type="submit" class="btn btn-custom">
                                <i class="fas fa-save me-2"></i>Salvar Senha de Aplicativo
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="step-card">
                    <div class="step-number">6</div>
                    <div class="step-content">
                        <h5>Teste a Configuração</h5>
                        <p>Após salvar a senha, teste se o envio de e-mails está funcionando:</p>
                        <button type="button" class="btn btn-outline-primary" onclick="testarEnvio()">
                            <i class="fas fa-paper-plane me-2"></i>Testar Envio de E-mail
                        </button>
                        <div id="resultado-teste" class="mt-3"></div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="configurar_smtp.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Voltar às Configurações SMTP
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Formulário de senha de aplicativo
            $("#formSenhaApp").on("submit", function(e) {
                e.preventDefault();
                
                const senha = $("#senha_aplicativo").val();
                
                if (!senha) {
                    alert("Por favor, digite a senha de aplicativo!");
                    return;
                }
                
                const formData = new FormData();
                formData.append("senha_aplicativo", senha);
                formData.append("action", "salvar_senha_aplicativo");
                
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
                        alert("❌ Erro ao salvar senha de aplicativo. Tente novamente.");
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });
            });
        });
        
        function testarEnvio() {
            const resultadoDiv = document.getElementById('resultado-teste');
            resultadoDiv.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin me-2"></i>Testando envio de e-mail...</div>';
            
            $.ajax({
                url: 'teste_envio_email.php',
                type: 'GET',
                success: function(response) {
                    resultadoDiv.innerHTML = response;
                },
                error: function() {
                    resultadoDiv.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>Erro ao testar envio de e-mail.</div>';
                }
            });
        }
    </script>
</body>
</html>
