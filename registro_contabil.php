<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';

try {
    $pdo = conectarDB();
    $stmt = $pdo->query("
        SELECT rc.*, u.nome as nome_unidade 
        FROM registro_contabil rc 
        LEFT JOIN unidades u ON rc.unidade = u.id 
        ORDER BY rc.created_at DESC
    ");
    $registros = $stmt->fetchAll();
    $linhas = count($registros);
} catch (Exception $e) {
    $registros = [];
    $linhas = 0;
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
    <title>REGISTRO CONTÁBIL</title>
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
        
        /* Estilos para botões de ação */
        .btn-sm {
            padding: 4px 8px !important;
            font-size: 12px !important;
            margin: 1px !important;
            white-space: nowrap !important;
            display: inline-block !important;
        }
        
        /* Garantir que os botões não quebrem linha */
        td:last-child {
            white-space: nowrap !important;
            width: 120px !important;
        }
        
        /* Ajustar largura da tabela */
        .table {
            width: 100% !important;
            table-layout: fixed !important;
            margin-bottom: 0 !important;
        }
        
        /* Garantir que o container da tabela ocupe toda a largura */
        .table-responsive {
            width: 100% !important;
            overflow-x: auto !important;
        }
        
        /* Remover scroll horizontal desnecessário */
        .dataTables_wrapper {
            overflow-x: hidden !important;
        }
        
        /* Estilos para o campo de pesquisa */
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
        
        /* Estilos para paginação */
        .dataTables_paginate {
            margin-top: 15px !important;
        }
        
        .dataTables_info {
            margin-top: 15px !important;
            color: #6c757d !important;
            font-size: 14px !important;
        }
        
        /* Sistema de Notificações Toast */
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
        
        /* Estilos para modais */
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
    <?php if (isset($erro)): ?>
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $erro; ?>
        </div>
    <?php else: ?>

    <div class="container-fluid" style="width: 100%; max-width: 100%; padding: 0;">
        <!-- Cabeçalho com título e botão voltar -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="fas fa-calculator me-2"></i>REGISTRO CONTÁBIL</h4>
            <div>
                <button class="btn btn-primary btn-sm me-2" id="btnNovoRegistro" type="button">
                    <i class="fas fa-plus me-2"></i>Novo Registro
                </button>
                <button class="btn btn-secondary btn-sm" id="btnVoltar" type="button">
                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelaRegistros" class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Responsável</th>
                        <th>Substituto</th>
                        <th>Unidade</th>
                        <th>Data Criação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $registro): ?>
                        <tr>
                            <td><?php echo $registro['id']; ?></td>
                            <td><?php echo htmlspecialchars($registro['nome_responsavel'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($registro['nome_substituto'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($registro['nome_unidade'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($registro['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1 btn-editar" 
                                        data-registro-id="<?php echo $registro['id']; ?>"
                                        data-nome-responsavel="<?php echo htmlspecialchars($registro['nome_responsavel'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-nome-substituto="<?php echo htmlspecialchars($registro['nome_substituto'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-unidade="<?php echo $registro['unidade']; ?>"
                                        title="Editar Registro">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-excluir" 
                                        data-registro-id="<?php echo $registro['id']; ?>"
                                        title="Excluir Registro">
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
                    <h5 class="modal-title">Novo Registro Contábil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formCadastro">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nomeResponsavel" class="form-label">Nome do Responsável *</label>
                            <input type="text" class="form-control" id="nomeResponsavel" name="nome_responsavel" required>
                        </div>
                        <div class="mb-3">
                            <label for="nomeSubstituto" class="form-label">Nome do Substituto *</label>
                            <input type="text" class="form-control" id="nomeSubstituto" name="nome_substituto" required>
                        </div>
                        <div class="mb-3">
                            <label for="unidade" class="form-label">Unidade *</label>
                            <select class="form-select" id="unidade" name="unidade" required>
                                <option value="">Selecione uma unidade</option>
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
                    <h5 class="modal-title">Editar Registro Contábil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdicao">
                    <input type="hidden" name="action" value="editar">
                    <input type="hidden" id="idEdicao" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nomeResponsavelEdicao" class="form-label">Nome do Responsável *</label>
                            <input type="text" class="form-control" id="nomeResponsavelEdicao" name="nome_responsavel" required>
                        </div>
                        <div class="mb-3">
                            <label for="nomeSubstitutoEdicao" class="form-label">Nome do Substituto *</label>
                            <input type="text" class="form-control" id="nomeSubstitutoEdicao" name="nome_substituto" required>
                        </div>
                        <div class="mb-3">
                            <label for="unidadeEdicao" class="form-label">Unidade *</label>
                            <select class="form-select" id="unidadeEdicao" name="unidade" required>
                                <option value="">Selecione uma unidade</option>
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
        console.log('=== REGISTRO CONTABIL - Script carregando ===');
        console.log('jQuery disponível:', typeof $ !== 'undefined');
        console.log('Bootstrap disponível:', typeof bootstrap !== 'undefined');
        console.log('Document ready:', document.readyState);
        
        $(document).ready(function() {
            console.log('=== REGISTRO CONTABIL - Document ready executado ===');
            console.log('jQuery version:', $.fn.jquery);
            console.log('Bootstrap version:', bootstrap ? 'disponível' : 'não disponível');
            
            // Fix para modal em iframe - ajustar z-index e backdrop
            $('[id^="modal"]').on('show.bs.modal', function (e) {
                console.log('Modal show event');
                $(this).css('z-index', 99999);
                setTimeout(function() {
                    $('.modal-backdrop').css('z-index', 99998);
                }, 0);
            });
            
            // Inicializar DataTable
            $('#tabelaRegistros').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                },
                responsive: false,
                pageLength: 25,
                order: [[0, 'desc']],
                columnDefs: [
                    { targets: -1, orderable: false } // Desabilitar ordenação na coluna de ações
                ]
            });

            // Carregar unidades
            carregarUnidades();
            
            // Event listener para botão voltar
            $('#btnVoltar').on('click', function() {
                console.log('Botão voltar clicado');
                voltarDashboard();
            });
            
            // Event listener para botão novo registro
            $('#btnNovoRegistro').on('click', function() {
                console.log('Botão novo registro clicado');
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
            $(document).on('click', '.btn-editar', function() {
                const id = $(this).data('registro-id');
                const nomeResponsavel = $(this).data('nome-responsavel');
                const nomeSubstituto = $(this).data('nome-substituto');
                const unidade = $(this).data('unidade');
                
                const registro = {
                    id: id,
                    nome_responsavel: nomeResponsavel,
                    nome_substituto: nomeSubstituto,
                    unidade: unidade
                };
                
                editarRegistro(registro);
            });
            
            $(document).on('click', '.btn-excluir', function() {
                const id = $(this).data('registro-id');
                excluirRegistro(id);
            });

            // Formulário de cadastro
            $('#formCadastro').on('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                $.ajax({
                    url: 'ajax_registro_contabil.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            fecharModal('modalCadastro');
                            mostrarToast('Sucesso', 'Registro salvo com sucesso!', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            mostrarToast('Erro', response.message, 'error');
                        }
                    },
                    error: function() {
                        mostrarToast('Erro', 'Erro ao salvar registro', 'error');
                    }
                });
            });

            // Formulário de edição
            $('#formEdicao').on('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                $.ajax({
                    url: 'ajax_registro_contabil.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            fecharModal('modalEdicao');
                            mostrarToast('Sucesso', 'Registro atualizado com sucesso!', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            mostrarToast('Erro', response.message, 'error');
                        }
                    },
                    error: function() {
                        mostrarToast('Erro', 'Erro ao atualizar registro', 'error');
                    }
                });
            });
        }); // Fim do $(document).ready
        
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

        function carregarUnidades() {
            $.ajax({
                url: 'ajax_unidades.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const selectCadastro = $('#unidade');
                        const selectEdicao = $('#unidadeEdicao');
                        
                        selectCadastro.empty().append('<option value="">Selecione uma unidade</option>');
                        selectEdicao.empty().append('<option value="">Selecione uma unidade</option>');
                        
                        response.data.forEach(function(unidade) {
                            selectCadastro.append(`<option value="${unidade.id}">${unidade.nome}</option>`);
                            selectEdicao.append(`<option value="${unidade.id}">${unidade.nome}</option>`);
                        });
                    }
                }
            });
        }

        function editarRegistro(registro) {
            console.log('Editando registro:', registro);
            $('#idEdicao').val(registro.id);
            $('#nomeResponsavelEdicao').val(registro.nome_responsavel);
            $('#nomeSubstitutoEdicao').val(registro.nome_substituto);
            $('#unidadeEdicao').val(registro.unidade);
            abrirModal('modalEdicao');
        }

        function excluirRegistro(id) {
            if (confirm('Tem certeza que deseja excluir este registro?')) {
                $.ajax({
                    url: 'ajax_registro_contabil.php',
                    type: 'POST',
                    data: {
                        action: 'excluir',
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            mostrarToast('Sucesso', 'Registro excluído com sucesso!', 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            mostrarToast('Erro', response.message, 'error');
                        }
                    },
                    error: function() {
                        mostrarToast('Erro', 'Erro ao excluir registro', 'error');
                    }
                });
            }
        }

        function voltarDashboard() {
            console.log('voltarDashboard chamada');
            // Voltar para o dashboard principal
            parent.location.reload();
        }
        
        console.log('Funções globais definidas:', {
            voltarDashboard: typeof voltarDashboard,
            editarRegistro: typeof editarRegistro,
            excluirRegistro: typeof excluirRegistro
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
            
            // Remover o toast do DOM após ser escondido
            document.getElementById(toastId).addEventListener('hidden.bs.toast', function() {
                this.remove();
            });
        }
    </script>
</body>
</html>