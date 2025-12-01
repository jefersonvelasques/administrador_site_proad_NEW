<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';

// Verificar se está logado
if (!isset($_SESSION['usuario_id'])) {
    echo '<div class="alert alert-danger">Sessão expirada. <a href="login.php">Faça login novamente</a>.</div>';
    exit;
}

// Verificar se é administrador
if ($_SESSION['usuario_nivel'] !== 'Administrador') {
    echo '<div class="alert alert-danger">Acesso negado. Apenas administradores podem gerenciar usuários.</div>';
    exit;
}

try {
    $pdo = conectarDB();
    $stmt = $pdo->query("
        SELECT id, nome, email, nivel, ativo, created_at, primeiro_login
        FROM usuarios 
        ORDER BY created_at DESC
    ");
    $usuarios = $stmt->fetchAll();
} catch (Exception $e) {
    $usuarios = [];
    $erro = "Erro ao conectar com o banco de dados: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Gerenciar Usuários - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 15px;
            background: #f8f9fa;
            overflow-x: hidden;
            min-height: 100vh;
            width: 100%;
        }
        
        .btn-sm {
            padding: 4px 8px !important;
            font-size: 12px !important;
            margin: 1px !important;
            white-space: nowrap !important;
            display: inline-block !important;
        }
        
        td:last-child {
            white-space: nowrap !important;
            width: 120px !important;
        }
        
        .table {
            width: 100% !important;
            table-layout: fixed !important;
            margin-bottom: 0 !important;
        }
        
        .table-responsive {
            width: 100% !important;
            overflow-x: auto !important;
        }
        
        .dataTables_wrapper {
            overflow-x: hidden !important;
        }
        
        .dataTables_filter {
            margin-bottom: 15px !important;
        }
        
        .dataTables_filter input {
            border: 2px solid #dee2e6 !important;
            border-radius: 8px !important;
            padding: 8px 12px !important;
            font-size: 14px !important;
            width: 300px !important;
            transition: all 0.3s ease !important;
        }
        
        .dataTables_filter input:focus {
            border-color: #3498db !important;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25) !important;
            outline: none !important;
        }
        
        .dataTables_filter label {
            font-weight: 600 !important;
            color: #495057 !important;
            margin-bottom: 5px !important;
        }
        
        .dataTables_paginate {
            margin-top: 15px !important;
        }
        
        .dataTables_info {
            margin-top: 15px !important;
            color: #6c757d !important;
            font-size: 14px !important;
        }
        
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        
        .toast {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            border: none;
            margin-bottom: 15px;
            min-width: 350px;
            max-width: 450px;
            animation: slideInRight 0.3s ease-out;
        }
        
        .toast-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0;
            border: none;
            padding: 12px 16px;
        }
        
        .toast-body {
            padding: 16px;
            color: #333;
            font-size: 14px;
            line-height: 1.5;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0;
            border: none;
        }
        
        .modal-title {
            font-weight: 600;
        }
        
        .btn-close {
            filter: invert(1);
        }
        
        .modal-body {
            padding: 24px;
        }
        
        .modal-footer {
            border: none;
            padding: 16px 24px 24px;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .badge {
            font-size: 0.75rem;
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
        
        /* Fix para DataTable em iframe */
        .dataTables_wrapper {
            width: 100% !important;
            overflow-x: auto !important;
        }
        
        .dataTables_scrollHead {
            overflow-x: auto !important;
        }
        
        .dataTables_scrollBody {
            overflow-x: auto !important;
        }
        
        /* Garantir que a coluna de ações seja visível */
        .table td:last-child {
            min-width: 120px !important;
            white-space: nowrap !important;
        }
        
        /* Fix para botões na coluna de ações */
        .btn-editar-usuario, .btn-excluir-usuario {
            display: inline-block !important;
            margin: 1px !important;
        }
    </style>
</head>
<body>
    <!-- Debug: Verificar se scripts estão carregando -->
    <script>
        console.log('Página carregada. Bootstrap carregado:', typeof bootstrap !== 'undefined');
    </script>
    
    <?php if (isset($erro)): ?>
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $erro; ?>
        </div>
    <?php else: ?>

    <div class="container-fluid" style="width: 100%; max-width: 100%; padding: 0;">
        <!-- Cabeçalho com título e botões -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="fas fa-users me-2"></i>GERENCIAR USUÁRIOS</h4>
            <div>
                <button class="btn btn-primary btn-sm me-2" id="btnNovoUsuario" type="button">
                    <i class="fas fa-plus me-2"></i>Novo Usuário
                </button>
                <button class="btn btn-secondary btn-sm" id="btnVoltar" type="button">
                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelaUsuarios" class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Nível</th>
                        <th>Status</th>
                        <th>Primeiro Login</th>
                        <th>Data Criação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?php echo $usuario['id']; ?></td>
                            <td><?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $usuario['nivel'] == 'Administrador' ? 'danger' : 
                                        ($usuario['nivel'] == 'Apoio TED' ? 'primary' : 
                                        ($usuario['nivel'] == 'Apoio Comunicação' ? 'warning' : 'info')); 
                                ?>">
                                    <?php echo $usuario['nivel']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $usuario['ativo'] ? 'success' : 'secondary'; ?>">
                                    <?php echo $usuario['ativo'] ? 'Ativo' : 'Inativo'; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $usuario['primeiro_login'] ? 'warning' : 'success'; ?>">
                                    <?php echo $usuario['primeiro_login'] ? 'Sim' : 'Não'; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($usuario['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1 btn-editar-usuario" 
                                        data-usuario-id="<?php echo $usuario['id']; ?>"
                                        data-nome="<?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-email="<?php echo htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-perfil="<?php echo htmlspecialchars($usuario['nivel'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-ativo="<?php echo $usuario['ativo'] ? '1' : '0'; ?>"
                                        title="Editar Usuário">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-excluir-usuario" 
                                        data-usuario-id="<?php echo $usuario['id']; ?>"
                                        title="Excluir Usuário">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php endif; ?>

    <!-- Modal Cadastro -->
    <div class="modal fade" id="modalCadastro" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Novo Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formCadastro">
                    <input type="hidden" name="action" value="cadastrar">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha *</label>
                            <input type="password" class="form-control" id="senha" name="senha" required minlength="6">
                            <div class="form-text">Mínimo 6 caracteres</div>
                        </div>
                        <div class="mb-3">
                            <label for="nivel" class="form-label">Nível de Acesso *</label>
                            <select class="form-select" id="nivel" name="nivel" required>
                                <option value="">Selecione um nível</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Apoio TED">Apoio TED</option>
                                <option value="Apoio Comunicação">Apoio Comunicação</option>
                                <option value="Apoio Conformidade">Apoio Conformidade</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edição -->
    <div class="modal fade" id="modalEdicao" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdicao">
                    <input type="hidden" name="action" value="editar">
                    <input type="hidden" id="idEdicao" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nomeEdicao" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control" id="nomeEdicao" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <label for="emailEdicao" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="emailEdicao" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="senhaEdicao" class="form-label">Nova Senha (deixe em branco para manter)</label>
                            <input type="password" class="form-control" id="senhaEdicao" name="senha" minlength="6">
                            <div class="form-text">Mínimo 6 caracteres</div>
                        </div>
                        <div class="mb-3">
                            <label for="nivelEdicao" class="form-label">Nível de Acesso *</label>
                            <select class="form-select" id="nivelEdicao" name="nivel" required>
                                <option value="">Selecione um nível</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Apoio TED">Apoio TED</option>
                                <option value="Apoio Comunicação">Apoio Comunicação</option>
                                <option value="Apoio Conformidade">Apoio Conformidade</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ativoEdicao" class="form-label">Status</label>
                            <select class="form-select" id="ativoEdicao" name="ativo">
                                <option value="1">Ativo</option>
                                <option value="0">Inativo</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Atualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Container para notificações toast -->
    <div class="toast-container"></div>

    <script src="js/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        // Log imediato para debug
        console.log('=== USUARIOS.PHP - Script carregando ===');
        console.log('jQuery disponível:', typeof $ !== 'undefined');
        console.log('Bootstrap disponível:', typeof bootstrap !== 'undefined');
        
        $(document).ready(function() {
            console.log('=== USUARIOS - Document ready executado ===');
            console.log('jQuery version:', $.fn.jquery);
            console.log('Bootstrap version:', bootstrap ? 'disponível' : 'não disponível');
            console.log('Modal encontrado:', $('#modalCadastro').length);
            
            // Fix para modal em iframe - ajustar z-index e backdrop
            $('#modalCadastro, #modalEdicao').on('show.bs.modal', function (e) {
                console.log('Modal show event triggered');
                // Garantir que o modal e backdrop tenham z-index alto
                $(this).css('z-index', 99999);
                setTimeout(function() {
                    $('.modal-backdrop').css('z-index', 99998);
                }, 0);
            });
            
            // Event listener para botão voltar
            $('#btnVoltar').on('click', function() {
                console.log('Botão voltar clicado');
                voltarPrincipal();
            });
            
            // Event listener para botão novo usuário
            $('#btnNovoUsuario').on('click', function() {
                console.log('Botão novo usuário clicado');
                abrirModal('modalCadastro');
            });
            
            // Listeners para fechar modals
            $('.btn-close, [data-bs-dismiss="modal"]').on('click', function() {
                const modal = $(this).closest('.modal');
                fecharModal(modal.attr('id'));
            });
            
            // Clicar fora do modal fecha
            $(document).on('click', '.modal-backdrop', function() {
                fecharModal('modalCadastro');
                fecharModal('modalEdicao');
            });
            
            // Event listeners para botões de ação
            $(document).on('click', '.btn-editar-usuario', function() {
                console.log('=== BOTÃO EDITAR USUÁRIO CLICADO ===');
                console.log('Elemento:', this);
                console.log('Classes:', this.className);
                
                const id = $(this).data('usuario-id');
                const nome = $(this).data('nome');
                const email = $(this).data('email');
                const nivel = $(this).data('perfil'); // data-perfil contém o nível
                const ativo = $(this).data('ativo');
                
                console.log('Dados extraídos:', {
                    id: id,
                    nome: nome,
                    email: email,
                    nivel: nivel,
                    ativo: ativo
                });
                
                if (!id) {
                    console.error('ERRO: ID do usuário não encontrado');
                    mostrarToast('Erro', 'ID do usuário não encontrado', 'error');
                    return;
                }
                
                const usuario = {
                    id: id,
                    nome: nome,
                    email: email,
                    nivel: nivel,
                    ativo: ativo
                };
                
                console.log('Chamando editarUsuario com:', usuario);
                editarUsuario(usuario);
            });
            
            $(document).on('click', '.btn-excluir-usuario', function() {
                console.log('=== BOTÃO EXCLUIR USUÁRIO CLICADO ===');
                console.log('Elemento:', this);
                
                const id = $(this).data('usuario-id');
                console.log('ID do usuário:', id);
                
                if (!id) {
                    console.error('ERRO: ID do usuário não encontrado');
                    mostrarToast('Erro', 'ID do usuário não encontrado', 'error');
                    return;
                }
                
                excluirUsuario(id);
            });
            
            // Inicializar DataTable
            $('#tabelaUsuarios').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                },
                responsive: false,
                pageLength: 25,
                order: [[0, 'desc']],
                columnDefs: [
                    { targets: -1, orderable: false } // Desabilitar ordenação na coluna de ações
                ],
                dom: 'lfrtip', // Simplificar controles
                scrollX: true, // Scroll horizontal se necessário
                autoWidth: false, // Desabilitar auto width
                fixedColumns: {
                    leftColumns: 0
                },
                initComplete: function() {
                    console.log('DataTable usuarios inicializado com sucesso');
                    console.log('Colunas:', this.api().columns().count());
                    console.log('Linhas:', this.api().rows().count());
                    
                    // Verificar se os botões estão sendo renderizados
                    const botoesEditar = $('.btn-editar-usuario');
                    const botoesExcluir = $('.btn-excluir-usuario');
                    
                    console.log('Botões editar encontrados:', botoesEditar.length);
                    console.log('Botões excluir encontrados:', botoesExcluir.length);
                    
                    if (botoesEditar.length > 0) {
                        console.log('Primeiro botão editar:', botoesEditar[0]);
                        console.log('Data attributes do primeiro botão:', {
                            id: $(botoesEditar[0]).data('usuario-id'),
                            nome: $(botoesEditar[0]).data('nome'),
                            email: $(botoesEditar[0]).data('email'),
                            perfil: $(botoesEditar[0]).data('perfil'),
                            ativo: $(botoesEditar[0]).data('ativo')
                        });
                    }
                }
            });

            // Formulário de cadastro
            $('#formCadastro').on('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                $.ajax({
                    url: 'ajax_usuarios.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            fecharModal('modalCadastro');
                            mostrarToast('Sucesso', 'Usuário salvo com sucesso!', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            mostrarToast('Erro', response.message, 'error');
                        }
                    },
                    error: function() {
                        mostrarToast('Erro', 'Erro ao salvar usuário', 'error');
                    }
                });
            });

            // Formulário de edição
            $('#formEdicao').on('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                $.ajax({
                    url: 'ajax_usuarios.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            fecharModal('modalEdicao');
                            mostrarToast('Sucesso', 'Usuário atualizado com sucesso!', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            mostrarToast('Erro', response.message, 'error');
                        }
                    },
                    error: function() {
                        mostrarToast('Erro', 'Erro ao atualizar usuário', 'error');
                    }
                });
            });
        }); // Fim do $(document).ready

        // Funções globais (fora do document.ready para serem acessíveis via onclick)
        console.log('Definindo funções globais...');
        
        // Funções para abrir/fechar modal (fallback sem Bootstrap)
        function abrirModal(modalId) {
            console.log('=== ABRIR MODAL ===');
            console.log('Modal ID:', modalId);
            console.log('Bootstrap disponível:', typeof bootstrap !== 'undefined');
            console.log('jQuery disponível:', typeof $ !== 'undefined');
            
            const modalElement = $('#' + modalId);
            console.log('Modal element encontrado:', modalElement.length);
            
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                try {
                    console.log('Tentando usar Bootstrap Modal...');
                    const modal = new bootstrap.Modal(document.getElementById(modalId));
                    modal.show();
                    console.log('Bootstrap Modal aberto com sucesso');
                } catch (error) {
                    console.log('Erro ao usar Bootstrap Modal:', error);
                    console.log('Usando fallback manual...');
                    abrirModalManual(modalId);
                }
            } else {
                console.log('Bootstrap não disponível, usando fallback manual...');
                abrirModalManual(modalId);
            }
        }
        
        function abrirModalManual(modalId) {
            console.log('Abrindo modal manualmente:', modalId);
            const modalElement = $('#' + modalId);
            
            // Remover backdrop existente
            $('.modal-backdrop').remove();
            
            // Mostrar modal
            modalElement.addClass('show').css({
                'display': 'block',
                'z-index': '99999',
                'position': 'fixed',
                'top': '0',
                'left': '0',
                'width': '100%',
                'height': '100%'
            });
            
            // Adicionar backdrop
            $('body').addClass('modal-open');
            $('body').append('<div class="modal-backdrop fade show" style="z-index: 99998; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);"></div>');
            
            // Centralizar modal
            const modalDialog = modalElement.find('.modal-dialog');
            modalDialog.css({
                'margin': '50px auto',
                'max-width': '500px'
            });
            
            console.log('Modal aberto manualmente com sucesso');
        }
        
        function fecharModal(modalId) {
            console.log('Fechando modal:', modalId);
            const modalElement = $('#' + modalId);
            modalElement.removeClass('show').css('display', 'none');
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
            console.log('Modal fechado com sucesso');
        }
        
        function editarUsuario(usuario) {
            console.log('=== EDITANDO USUÁRIO ===');
            console.log('Dados recebidos:', usuario);
            
            $('#idEdicao').val(usuario.id);
            $('#nomeEdicao').val(usuario.nome);
            $('#emailEdicao').val(usuario.email);
            
            // Definir nível com log de debug
            console.log('Definindo nível:', usuario.nivel);
            $('#nivelEdicao').val(usuario.nivel);
            console.log('Nível selecionado no select:', $('#nivelEdicao').val());
            
            // Definir ativo (converter para string se necessário)
            const ativoValue = usuario.ativo == 1 || usuario.ativo === '1' ? '1' : '0';
            console.log('Definindo ativo:', ativoValue);
            $('#ativoEdicao').val(ativoValue);
            console.log('Ativo selecionado no select:', $('#ativoEdicao').val());
            
            abrirModal('modalEdicao');
        }

        function excluirUsuario(id) {
            if (confirm('Tem certeza que deseja excluir este usuário?')) {
                $.ajax({
                    url: 'ajax_usuarios.php',
                    type: 'POST',
                    data: {
                        action: 'excluir',
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            mostrarToast('Sucesso', 'Usuário excluído com sucesso!', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            mostrarToast('Erro', response.message, 'error');
                        }
                    },
                    error: function() {
                        mostrarToast('Erro', 'Erro ao excluir usuário', 'error');
                    }
                });
            }
        }

        function voltarPrincipal() {
            console.log('voltarPrincipal chamada');
            parent.location.reload();
        }
        
        console.log('=== Funções globais definidas ===', {
            voltarPrincipal: typeof voltarPrincipal,
            abrirModal: typeof abrirModal,
            fecharModal: typeof fecharModal,
            editarUsuario: typeof editarUsuario,
            excluirUsuario: typeof excluirUsuario
        });

        function mostrarToast(titulo, mensagem, tipo) {
            const toastContainer = $('.toast-container');
            const toastId = 'toast-' + Date.now();
            
            let iconClass = 'fa fa-info-circle';
            if (tipo === 'success') iconClass = 'fa fa-check-circle';
            if (tipo === 'error') iconClass = 'fa fa-exclamation-circle';
            
            const toastHtml = `
                <div class="toast" id="${toastId}" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header">
                        <i class="${iconClass} me-2"></i>
                        <strong class="me-auto">${titulo}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        ${mensagem}
                    </div>
                </div>
            `;
            
            toastContainer.append(toastHtml);
            
            const toast = new bootstrap.Toast(document.getElementById(toastId), {
                autohide: true,
                delay: 4000
            });
            
            toast.show();
            
            document.getElementById(toastId).addEventListener('hidden.bs.toast', function() {
                this.remove();
            });
        }
    </script>
</body>
</html>
