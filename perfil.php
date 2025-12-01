<?php
require_once "config.php";

// Verificar se está logado
if (!isset($_SESSION["usuario_id"])) {
    echo "<div class=\"alert alert-danger\">Sessão expirada. <a href=\"login.php\">Faça login novamente</a>.</div>";
    exit;
}

try {
    $pdo = conectarDB();
    $stmt = $pdo->prepare("
        SELECT id, nome, email, nivel, ativo, created_at, primeiro_login
        FROM usuarios 
        WHERE id = ?
    ");
    $stmt->execute([$_SESSION["usuario_id"]]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        echo "<div class=\"alert alert-danger\">Usuário não encontrado.</div>";
        exit;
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
    <title>Meu Perfil - SISPROAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .profile-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            margin: 20px auto;
            max-width: 1200px;
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .profile-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(-50%, -50%) rotate(0deg); }
            50% { transform: translate(-50%, -50%) rotate(180deg); }
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 48px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 1;
        }
        
        .profile-name {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }
        
        .profile-level {
            font-size: 1.2rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        
        .profile-content {
            padding: 40px;
        }
        
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .info-card h5 {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .info-card h5 i {
            margin-right: 10px;
            font-size: 1.2em;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .badge-level {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .badge-status {
            padding: 6px 12px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.9em;
        }
        
        .badge-active {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .stat-item:hover {
            border-color: #667eea;
            transform: translateY(-3px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-weight: 600;
        }
        
        .btn-custom {
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }
        
        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-custom:hover::before {
            left: 100%;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success-custom {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.4);
        }
        
        .btn-danger-custom {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
        }
        
        .btn-danger-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(220, 53, 69, 0.4);
        }
        
        .btn-outline-danger {
            border: 2px solid #dc3545;
            color: #dc3545;
            background: transparent;
        }
        
        .btn-outline-danger:hover {
            background: #dc3545;
            color: white;
        }
        
        .btn-info-custom {
            background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
            color: white;
        }
        
        .btn-info-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(23, 162, 184, 0.4);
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
        
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
        }
        
        .toast {
            border-radius: 10px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .toast-header {
            border-radius: 10px 10px 0 0;
            border: none;
        }
        
        .toast-body {
            padding: 15px 20px;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 768px) {
            .profile-header {
                padding: 30px 20px;
            }
            
            .profile-name {
                font-size: 2rem;
            }
            
            .profile-content {
                padding: 20px;
            }
            
            .info-card {
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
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
    <div class="container-fluid">
        <div class="profile-container">
            <!-- Header do Perfil -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h1 class="profile-name"><?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="profile-level">
                    <span class="badge-level"><?php echo htmlspecialchars($usuario['nivel'], ENT_QUOTES, 'UTF-8'); ?></span>
                </p>
            </div>
            
            <!-- Conteúdo do Perfil -->
            <div class="profile-content">
                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo $erro; ?>
                    </div>
                <?php endif; ?>
                
                <div class="row">
                    <!-- Informações Pessoais -->
                    <div class="col-lg-6">
                        <div class="info-card">
                            <h5><i class="fas fa-user"></i> Informações Pessoais</h5>
                            <div class="info-item">
                                <span class="info-label">Nome Completo:</span>
                                <span class="info-value"><?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email:</span>
                                <span class="info-value"><?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Nível de Acesso:</span>
                                <span class="info-value">
                                    <span class="badge-level"><?php echo htmlspecialchars($usuario['nivel'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Status da Conta:</span>
                                <span class="info-value">
                                    <span class="badge-status <?php echo $usuario['ativo'] ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?php echo $usuario['ativo'] ? 'Ativo' : 'Inativo'; ?>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informações do Sistema -->
                    <div class="col-lg-6">
                        <div class="info-card">
                            <h5><i class="fas fa-info-circle"></i> Informações do Sistema</h5>
                            <div class="info-item">
                                <span class="info-label">ID do Usuário:</span>
                                <span class="info-value">#<?php echo $usuario['id']; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Data de Criação:</span>
                                <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($usuario['created_at'])); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Primeiro Login:</span>
                                <span class="info-value">
                                    <span class="badge-status <?php echo $usuario['primeiro_login'] ? 'badge-inactive' : 'badge-active'; ?>">
                                        <?php echo $usuario['primeiro_login'] ? 'Pendente' : 'Concluído'; ?>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Estatísticas -->
                <div class="info-card">
                    <h5><i class="fas fa-chart-bar"></i> Estatísticas</h5>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number">1</div>
                            <div class="stat-label">Login Realizado</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo floor((time() - strtotime($usuario['created_at'])) / 86400); ?></div>
                            <div class="stat-label">Dias no Sistema</div>
                        </div>
                    </div>
                </div>
                
                <!-- Ações Rápidas -->
                <div class="info-card">
                    <h5><i class="fas fa-bolt"></i> Ações Rápidas</h5>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-primary-custom btn-custom w-100" data-bs-toggle="modal" data-bs-target="#modalAlterarSenha">
                                <i class="fas fa-key me-2"></i>Alterar Senha
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-success-custom btn-custom w-100" data-bs-toggle="modal" data-bs-target="#modalEditarPerfil">
                                <i class="fas fa-edit me-2"></i>Editar Perfil
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-info-custom btn-custom w-100" onclick="voltarPrincipal()">
                                <i class="fas fa-arrow-left me-2"></i>Voltar
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="logout.php" class="btn btn-outline-danger btn-custom w-100" onclick="return confirm('Tem certeza que deseja sair do sistema?')">
                                <i class="fas fa-sign-out-alt me-2"></i>Sair do Sistema
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Alterar Senha -->
    <div class="modal fade" id="modalAlterarSenha" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-key me-2"></i>Alterar Senha
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formAlterarSenha">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="senhaAtual" class="form-label">Senha Atual</label>
                            <input type="password" class="form-control" id="senhaAtual" name="senha_atual" required>
                        </div>
                        <div class="mb-3">
                            <label for="novaSenha" class="form-label">Nova Senha</label>
                            <input type="password" class="form-control" id="novaSenha" name="nova_senha" required minlength="6">
                        </div>
                        <div class="mb-3">
                            <label for="confirmarSenha" class="form-label">Confirmar Nova Senha</label>
                            <input type="password" class="form-control" id="confirmarSenha" name="confirmar_senha" required minlength="6">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary-custom btn-custom">Alterar Senha</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modal Editar Perfil -->
    <div class="modal fade" id="modalEditarPerfil" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Editar Perfil
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditarPerfil">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nomeCompleto" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="nomeCompleto" name="nome" value="<?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="emailPerfil" class="form-label">Email</label>
                            <input type="email" class="form-control" id="emailPerfil" name="email" value="<?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success-custom btn-custom">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Toast Container -->
    <div class="toast-container"></div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Formulário de alteração de senha
            $("#formAlterarSenha").on("submit", function(e) {
                e.preventDefault();
                
                const senhaAtual = $("#senhaAtual").val();
                const novaSenha = $("#novaSenha").val();
                const confirmarSenha = $("#confirmarSenha").val();
                
                if (novaSenha !== confirmarSenha) {
                    mostrarToast("Erro", "As senhas não coincidem", "error");
                    return;
                }
                
                if (novaSenha.length < 6) {
                    mostrarToast("Erro", "A nova senha deve ter pelo menos 6 caracteres", "error");
                    return;
                }
                
                const formData = new FormData();
                formData.append("senha_atual", senhaAtual);
                formData.append("nova_senha", novaSenha);
                formData.append("confirmar_senha", confirmarSenha);
                formData.append("action", "alterar_senha");
                
                $.ajax({
                    url: "ajax_perfil.php",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            $("#modalAlterarSenha").modal("hide");
                            $("#formAlterarSenha")[0].reset();
                            mostrarToast("Sucesso", "Senha alterada com sucesso!", "success");
                        } else {
                            mostrarToast("Erro", response.message, "error");
                        }
                    },
                    error: function() {
                        mostrarToast("Erro", "Erro ao alterar senha", "error");
                    }
                });
            });

            // Formulário de edição de perfil
            $("#formEditarPerfil").on("submit", function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                formData.append("action", "editar_perfil");
                
                $.ajax({
                    url: "ajax_perfil.php",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            $("#modalEditarPerfil").modal("hide");
                            mostrarToast("Sucesso", "Perfil atualizado com sucesso!", "success");
                            // Recarregar a página após 1 segundo
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        } else {
                            mostrarToast("Erro", response.message, "error");
                        }
                    },
                    error: function() {
                        mostrarToast("Erro", "Erro ao atualizar perfil", "error");
                    }
                });
            });
        });

        function voltarPrincipal() {
            // Verificar se está em iframe (página principal)
            if (window.parent && window.parent !== window) {
                // Se estiver em iframe, fechar o modal ou voltar para a página principal
                window.parent.location.href = "principal.php";
            } else {
                // Se não estiver em iframe, redirecionar normalmente
                window.location.href = "principal.php";
            }
        }


        function mostrarToast(titulo, mensagem, tipo) {
            const toastContainer = $(".toast-container");
            const toastId = "toast-" + Date.now();
            
            let iconClass = "fas fa-info-circle";
            let bgClass = "bg-primary";
            
            if (tipo === "success") {
                iconClass = "fas fa-check-circle";
                bgClass = "bg-success";
            } else if (tipo === "error") {
                iconClass = "fas fa-exclamation-triangle";
                bgClass = "bg-danger";
            }
            
            const toastHtml = `
                <div class="toast ${bgClass} text-white" id="${toastId}" role="alert">
                    <div class="toast-header ${bgClass} text-white border-0">
                        <i class="${iconClass} me-2"></i>
                        <strong class="me-auto">${titulo}</strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                    </div>
                    <div class="toast-body">
                        ${mensagem}
                    </div>
                </div>
            `;
            
            toastContainer.append(toastHtml);
            
            const toast = new bootstrap.Toast(document.getElementById(toastId));
            toast.show();
            
            // Remover o toast após ser escondido
            document.getElementById(toastId).addEventListener('hidden.bs.toast', function() {
                this.remove();
            });
        }
    </script>
</body>
</html>
