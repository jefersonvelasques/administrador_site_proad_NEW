<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Nova Comunicação Oficial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .btn-custom {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: linear-gradient(45deg, #95a5a6, #7f8c8d);
            border: none;
        }
        .btn-warning {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            border: none;
        }
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        .is-invalid {
            border-color: #e74c3c !important;
        }
        .invalid-feedback {
            display: block;
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 0.25rem;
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
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-envelope me-2"></i>Cadastrar Nova Comunicação Oficial
                        </h4>
                    </div>
                    <div class="card-body">
                        <form id="formComunicacao" enctype="multipart/form-data">
                            <div class="row">
                                <!-- Número -->
                                <div class="col-md-6 mb-3">
                                    <label for="numero" class="form-label">Número <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="numero" name="numero" required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <!-- Tipo -->
            <div class="col-md-6 mb-3">
                <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                <div class="input-group">
                    <select class="form-select" id="tipo" name="tipo" required>
                        <option value="">Selecione o tipo</option>
                    </select>
                    <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('tipo_comunicacao', '#tipo')" title="Adicionar novo tipo de comunicação">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="invalid-feedback"></div>
            </div>

                                <!-- Emitente -->
            <div class="col-md-6 mb-3">
                <label for="emitente" class="form-label">Emitente <span class="text-danger">*</span></label>
                <div class="input-group">
                    <select class="form-select" id="emitente" name="emitente" required>
                        <option value="">Selecione o emitente</option>
                    </select>
                    <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('emitente', '#emitente')" title="Adicionar novo emitente">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="invalid-feedback"></div>
            </div>

                                <!-- Data de Publicação -->
                                <div class="col-md-6 mb-3">
                                    <label for="publicacao" class="form-label">Data de Publicação <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="publicacao" name="publicacao" required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <!-- Assunto -->
                                <div class="col-12 mb-3">
                                    <label for="assunto" class="form-label">Assunto <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="assunto" name="assunto" rows="3" required></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <!-- Link do Documento -->
                                <div class="col-md-6 mb-3">
                                    <label for="linkdoc" class="form-label">Anexo</label>
                                    <input type="file" class="form-control" id="linkdoc" name="linkdoc" accept=".pdf,.html,.xlsx">
                                    <div class="form-text">São aceitos extensões .pdf, .html e .xlsx</div>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <!-- Link de Redirecionamento -->
                                <div class="col-md-6 mb-3">
                                    <label for="linkredirect" class="form-label">Link de Redirecionamento</label>
                                    <input type="url" class="form-control" id="linkredirect" name="linkredirect" placeholder="https://exemplo.com">
                                    <div class="form-text">URL externa (opcional)</div>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <!-- Botões -->
                            <div class="d-flex justify-content-between mt-4">
                                <div>
                                    <button type="button" class="btn btn-secondary me-2" onclick="voltar()">
                                        <i class="fas fa-arrow-left me-2"></i>Voltar
                                    </button>
                                    <button type="button" class="btn btn-warning" onclick="cancelar()">
                                        <i class="fas fa-times me-2"></i>Cancelar
                                    </button>
                                </div>
                                <button type="submit" class="btn btn-custom">
                                    <i class="fas fa-save me-2"></i>Cadastrar Comunicação
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <i class="fas fa-info-circle text-primary me-2"></i>
                <strong class="me-auto">Sistema</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toast-message">
                Mensagem do sistema
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Configurar formulário
            configurarFormulario();
            
            // Event listeners para limpar erros
            $('input, select, textarea').on('input change', function() {
                clearFieldErrors(this);
            });
            
            // Carregar opções dos selects
            carregarOpcoesSelects();
        });

        function carregarOpcoesSelects() {
            // Carregar Tipo de Comunicação
            carregarSelect('tipo_comunicacao', '#tipo');
            
            // Carregar Emitente
            carregarSelect('emitente', '#emitente');
        }
        
        function carregarSelect(tipo, selector) {
            $.ajax({
                url: 'ajax_buscar_opcoes.php',
                type: 'GET',
                data: { tipo: tipo },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const select = $(selector);
                        select.find('option:not(:first)').remove(); // Remove todas as opções exceto a primeira
                        
                        response.data.forEach(function(item) {
                            select.append(`<option value="${item.nome}">${item.nome}</option>`);
                        });
                    }
                },
                error: function() {
                    console.error('Erro ao carregar opções para ' + tipo);
                }
            });
        }
        
        // Função para abrir cadastro rápido
        function abrirCadastroRapido(tipo, selector) {
            const modal = $(`
                <div class="modal fade" id="modalCadastroRapido" tabindex="-1" aria-labelledby="modalCadastroRapidoLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalCadastroRapidoLabel">
                                    <i class="fas fa-plus me-2"></i>Adicionar ${tipo.replace('_', ' ').toUpperCase()}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formCadastroRapido">
                                    <div class="mb-3">
                                        <label for="nomeRapido" class="form-label">Nome <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nomeRapido" name="nome" required>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Cancelar
                                </button>
                                <button type="button" class="btn btn-primary" onclick="salvarCadastroRapido('${tipo}', '${selector}')">
                                    <i class="fas fa-save me-2"></i>Salvar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `);
            
            $('body').append(modal);
            $('#modalCadastroRapido').modal('show');
            
            // Remover modal quando fechado
            $('#modalCadastroRapido').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }
        
        function salvarCadastroRapido(tipo, selector) {
            const nome = $('#nomeRapido').val().trim();
            
            if (!nome) {
                alert('Por favor, informe o nome.');
                return;
            }
            
            $.ajax({
                url: `ajax_${tipo}.php`,
                type: 'POST',
                data: { 
                    acao: 'salvar',
                    nome: nome,
                    ativo: 1
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modalCadastroRapido').modal('hide');
                        
                        // Recarregar o select
                        carregarSelect(tipo, selector);
                        
                        // Selecionar o item recém-criado
                        setTimeout(() => {
                            $(selector).val(nome);
                        }, 500);
                        
                        alert('Item adicionado com sucesso!');
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao salvar. Tente novamente.');
                }
            });
        }

        function configurarFormulario() {
            $('#formComunicacao').on('submit', function(e) {
                e.preventDefault();
                
                // Limpar erros anteriores
                clearAllFieldErrors();
                
                // Validar campos obrigatórios
                const requiredFields = ['numero', 'tipo', 'emitente', 'publicacao', 'assunto'];
                let hasErrors = false;
                
                requiredFields.forEach(function(fieldName) {
                    const field = document.getElementById(fieldName);
                    if (!field.value.trim()) {
                        highlightEmptyRequiredField(field);
                        hasErrors = true;
                    }
                });
                
                if (hasErrors) {
                    showNotification('Preencha todos os campos obrigatórios que estão em vermelho', 'error');
                    return;
                }
                
                // Validar arquivo se fornecido
                const fileInput = document.getElementById('linkdoc');
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const allowedTypes = ['application/pdf', 'text/html', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
                    const allowedExtensions = ['pdf', 'html', 'xlsx'];
                    const fileExtension = file.name.split('.').pop().toLowerCase();
                    
                    if (!allowedTypes.includes(file.type) && !allowedExtensions.includes(fileExtension)) {
                        showNotification('Por favor, selecione apenas arquivos PDF, HTML ou XLSX', 'error');
                        return;
                    }
                }
                
                // Enviar formulário
                enviarFormulario();
            });
        }

        function enviarFormulario() {
            const formData = new FormData(document.getElementById('formComunicacao'));
            
            $.ajax({
                url: 'salvar_comunicacao.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showNotification('Comunicação oficial cadastrada com sucesso!', 'success');
                        setTimeout(() => {
                            window.location.href = 'comunicacao_oficial_iframe.php';
                        }, 1500);
                    } else {
                        if (response.validation_errors) {
                            processValidationError(response.validation_errors);
                        } else {
                            showNotification('Erro: ' + response.message, 'error');
                        }
                    }
                },
                error: function() {
                    showNotification('Erro ao cadastrar comunicação oficial', 'error');
                }
            });
        }

        function processValidationError(errors) {
            Object.keys(errors).forEach(function(fieldName) {
                const field = document.getElementById(fieldName);
                if (field) {
                    field.classList.add('is-invalid');
                    const feedback = field.parentNode.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.textContent = errors[fieldName];
                    }
                }
            });
            showNotification('Corrija os erros destacados em vermelho', 'error');
        }

        function highlightEmptyRequiredField(field) {
            field.classList.add('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.textContent = 'Este campo é obrigatório';
            }
        }

        function clearFieldErrors(field) {
            field.classList.remove('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.textContent = '';
            }
        }

        function clearAllFieldErrors() {
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
        }

        function voltar() {
            window.location.href = 'comunicacao_oficial_iframe.php';
        }

        function cancelar() {
            window.location.href = 'comunicacao_oficial_iframe.php';
        }

        function showNotification(message, type = 'info') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            // Definir ícone e cor baseado no tipo
            let iconClass = 'fas fa-info-circle text-primary';
            let headerClass = '';
            
            switch(type) {
                case 'success':
                    iconClass = 'fas fa-check-circle text-success';
                    headerClass = 'bg-success text-white';
                    break;
                case 'error':
                    iconClass = 'fas fa-exclamation-circle text-danger';
                    headerClass = 'bg-danger text-white';
                    break;
                case 'warning':
                    iconClass = 'fas fa-exclamation-triangle text-warning';
                    headerClass = 'bg-warning text-dark';
                    break;
                default:
                    iconClass = 'fas fa-info-circle text-primary';
                    headerClass = 'bg-primary text-white';
            }
            
            // Atualizar conteúdo
            toast.querySelector('.toast-header i').className = iconClass;
            toast.querySelector('.toast-header').className = `toast-header ${headerClass}`;
            toastMessage.textContent = message;
            
            // Mostrar toast
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
        }
    </script>
</body>
</html>
