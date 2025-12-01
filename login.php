<?php
require_once 'config.php';

// Se já estiver logado, redirecionar para principal
if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'] === true) {
    header('Location: principal.php');
    exit();
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    
    if (empty($email) || empty($senha)) {
        $erro = 'Por favor, preencha todos os campos.';
    } else {
        try {
            $pdo = conectarDB();
            $stmt = $pdo->prepare("SELECT id, email, senha, nome, nivel, primeiro_login, ativo FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($usuario) {
                if (!$usuario['ativo']) {
                    $erro = 'Usuário inativo. Entre em contato com o administrador.';
                } elseif (password_verify($senha, $usuario['senha'])) {
                    $_SESSION['usuario_logado'] = true;
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_email'] = $usuario['email'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_nivel'] = $usuario['nivel'];
                    $_SESSION['primeiro_login'] = $usuario['primeiro_login'];
                    
                    // Se for primeiro login, redirecionar para alteração de senha
                    if ($usuario['primeiro_login']) {
                        header('Location: alterar_senha.php');
                        exit();
                    }
                    
                    header('Location: principal.php');
                    exit();
                } else {
                    $erro = 'Senha incorreta.';
                }
            } else {
                $erro = 'Email não encontrado.';
            }
        } catch (Exception $e) {
            $erro = 'Erro interno do servidor: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .login-form {
            padding: 2rem;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            color: white;
            width: 100%;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .back-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            color: #764ba2;
        }
        .forgot-password-link {
            color: #dc3545;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9em;
        }
        .forgot-password-link:hover {
            color: #c82333;
            text-decoration: underline;
        }
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }
        .modal-body {
            padding: 30px;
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
        /* Fix para modal em iframe */
        .modal {
            position: fixed !important;
            z-index: 99999 !important;
        }
        
        .modal-backdrop {
            position: fixed !important;
            z-index: 99998 !important;
        }
        
        body.modal-open {
            overflow: hidden !important;
            padding-right: 0 !important;
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-container">
                    <div class="login-header">
                        <i class="fas fa-user-shield fa-3x mb-3"></i>
                        <h3>Área Administrativa</h3>
                        <p class="mb-0">Faça login para acessar o painel</p>
                    </div>
                    <div class="login-form">
                        <?php if ($erro): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $erro; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="senha" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Senha
                                </label>
                                <input type="password" class="form-control" id="senha" name="senha" required>
                            </div>
                            
                            <button type="submit" class="btn btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i>Entrar
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="index.php" class="back-link">
                                <i class="fas fa-arrow-left me-1"></i>Voltar a Área Pública
                            </a>
                        </div>
                        
                        <div class="text-center mt-2">
                            <a href="javascript:void(0)" onclick="mostrarEsqueciSenha()" class="forgot-password-link">
                                <i class="fas fa-key me-1"></i>Esqueceu a senha?
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Esqueceu a Senha -->
    <div class="modal fade" id="modalEsqueciSenha" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-key me-2"></i>Recuperar Senha
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEsqueciSenha">
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Digite seu email para receber um link seguro de recuperação de senha.
                        </div>
                        <div class="mb-3">
                            <label for="emailRecuperacao" class="form-label">Email</label>
                            <input type="email" class="form-control" id="emailRecuperacao" name="email" required placeholder="Digite seu email cadastrado">
                        </div>
                        <div class="alert alert-warning">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>Segurança:</strong> Um link seguro será enviado para seu email. O link expira em 1 hora.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Enviar Link de Recuperação</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function mostrarEsqueciSenha() {
            $('#modalEsqueciSenha').modal('show');
        }

        $(document).ready(function() {
            // Formulário de recuperação de senha
            $("#formEsqueciSenha").on("submit", function(e) {
                e.preventDefault();
                
                const email = $("#emailRecuperacao").val();
                
                if (!email) {
                    alert("Por favor, digite seu email!");
                    return;
                }
                
                const formData = new FormData();
                formData.append("email", email);
                formData.append("action", "solicitar_recuperacao");
                
                // Desabilitar botão durante o envio
                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.text();
                submitBtn.prop('disabled', true).text('Enviando...');
                
                $.ajax({
                    url: "ajax_recuperar_senha.php",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            $("#modalEsqueciSenha").modal("hide");
                            $("#formEsqueciSenha")[0].reset();
                            alert("✅ " + response.message);
                        } else {
                            alert("❌ " + response.message);
                        }
                    },
                    error: function() {
                        alert("❌ Erro ao processar solicitação. Tente novamente.");
                    },
                    complete: function() {
                        // Reabilitar botão
                        submitBtn.prop('disabled', false).text(originalText);
                    }
                });
            });
        });
    </script>
</body>
</html>
