<?php
require_once 'config.php';
verificarPermissao('editar', 'ted_concedidos');

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: listar_concedidos_iframe.php');
    exit;
}

// Buscar dados do TED
try {
    $pdo = conectarDB();
    $stmt = $pdo->prepare("SELECT * FROM teds_concedidos WHERE id = ?");
    $stmt->execute([$id]);
    $ted = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ted) {
        header('Location: listar_concedidos_iframe.php');
        exit;
    }
} catch (Exception $e) {
    header('Location: listar_concedidos_iframe.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar TED Concedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .form-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-body {
            padding: 40px;
        }
        .section-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }
        .btn-voltar {
            background: linear-gradient(135deg, #6c757d, #495057);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-voltar:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            color: white;
        }
        .btn-salvar {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-salvar:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .file-preview {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .file-preview a {
            color: #007bff;
            text-decoration: none;
        }
        .file-preview a:hover {
            text-decoration: underline;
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
            <div class="col-lg-10">
                <div class="form-container">
                    <div class="form-header">
                        <h2><i class="fas fa-edit me-2"></i>Editar TED Concedido</h2>
                        <p class="mb-0">Atualize as informações do TED Concedido</p>
                    </div>
                    
                    <div class="form-body">
                        <form id="formEditarTED" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            
                            <!-- Seção 1: Informações Básicas -->
                            <h5 class="section-title"><i class="fas fa-info-circle me-2"></i>Informações Básicas</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="numero_termo" class="form-label">Número do TED *</label>
                                    <input type="text" class="form-control" id="numero_termo" name="numero_termo" 
                                           value="<?php echo htmlspecialchars($ted['numero_termo'], ENT_QUOTES, 'UTF-8'); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="situacao" class="form-label">Situação *</label>
                                    <div class="input-group">
                                        <select class="form-select" id="situacao" name="situacao" required>
                                            <option value="">Selecione...</option>
                                        </select>
                                        <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('situacao', '#situacao')" title="Adicionar nova situação">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-12">
                                    <label for="titulo_objeto" class="form-label">Título/Objeto *</label>
                                    <textarea class="form-control" id="titulo_objeto" name="titulo_objeto" rows="3" required><?php echo htmlspecialchars($ted['titulo_objeto_despesa'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                            </div>

                            <!-- Seção 2: Vigência e Valores -->
                            <h5 class="section-title"><i class="fas fa-calendar-alt me-2"></i>Vigência e Valores</h5>
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <label for="vigencia_inicial" class="form-label">Vigência Inicial</label>
                                    <input type="text" class="form-control date-field" id="vigencia_inicial" name="vigencia_inicial" 
                                           value="<?php echo $ted['vigencia_inicial'] && $ted['vigencia_inicial'] !== '0000-00-00' ? date('d/m/Y', strtotime($ted['vigencia_inicial'])) : ''; ?>" 
                                           placeholder="DD/MM/AAAA">
                                </div>
                                <div class="col-md-3">
                                    <label for="vigencia_final" class="form-label">Vigência Final</label>
                                    <input type="text" class="form-control date-field" id="vigencia_final" name="vigencia_final" 
                                           value="<?php echo $ted['vigencia_final'] && $ted['vigencia_final'] !== '0000-00-00' ? date('d/m/Y', strtotime($ted['vigencia_final'])) : ''; ?>" 
                                           placeholder="DD/MM/AAAA">
                                </div>
                                <div class="col-md-3">
                                    <label for="valor_firmado" class="form-label">Valor Firmado</label>
                                    <input type="text" class="form-control money-field" id="valor_firmado" name="valor_firmado" 
                                           value="<?php echo $ted['valor_firmado'] ? 'R$ ' . number_format($ted['valor_firmado'], 2, ',', '.') : ''; ?>" 
                                           placeholder="R$ 0,00">
                                </div>
                                <div class="col-md-3">
                                    <label for="valor_executado" class="form-label">Valor Executado</label>
                                    <input type="text" class="form-control money-field" id="valor_executado" name="valor_executado" 
                                           value="<?php echo $ted['valor_executado'] ? 'R$ ' . number_format($ted['valor_executado'], 2, ',', '.') : ''; ?>" 
                                           placeholder="R$ 0,00">
                                </div>
                            </div>

                            <!-- Seção 3: Dados do Proponente -->
                            <h5 class="section-title"><i class="fas fa-building me-2"></i>Dados do Proponente</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="proponente" class="form-label">Proponente *</label>
                                    <div class="input-group">
                                        <select class="form-select" id="proponente" name="proponente" required>
                                            <option value="">Selecione...</option>
                                        </select>
                                        <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('unidade_gestora', '#proponente')" title="Adicionar nova unidade gestora">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="coordenacao" class="form-label">Coordenação</label>
                                    <div class="input-group">
                                        <select class="form-select" id="coordenacao" name="coordenacao">
                                            <option value="">Selecione...</option>
                                        </select>
                                        <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('coordenacao', '#coordenacao')" title="Adicionar nova coordenação">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="tipo_aplicacao" class="form-label">Tipo de Aplicação</label>
                                    <div class="input-group">
                                        <select class="form-select" id="tipo_aplicacao" name="tipo_aplicacao">
                                            <option value="">Selecione...</option>
                                        </select>
                                        <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('tipo_aplicacao', '#tipo_aplicacao')" title="Adicionar novo tipo de aplicação">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="executante_ifms" class="form-label">Executante/Proponente <span class="required">*</span></label>
                                    <div class="input-group">
                                        <select class="form-select" id="executante_ifms" name="executante_ifms" required>
                                            <option value="">Selecione...</option>
                                        </select>
                                        <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('executante', '#executante_ifms')" title="Adicionar novo executante">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="plataforma" class="form-label">Plataforma</label>
                                    <div class="input-group">
                                        <select class="form-select" id="plataforma" name="plataforma">
                                            <option value="">Selecione...</option>
                                        </select>
                                        <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('plataforma', '#plataforma')" title="Adicionar nova plataforma">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="numero_siafi" class="form-label">Número SIAFI</label>
                                    <input type="text" class="form-control" id="numero_siafi" name="numero_siafi" 
                                           value="<?php echo htmlspecialchars($ted['numero_siafi'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Número SIAFI">
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="processo_suap" class="form-label">Processo SUAP</label>
                                    <input type="text" class="form-control" id="processo_suap" name="processo_suap" 
                                           value="<?php echo htmlspecialchars($ted['processo_suap'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Número do processo SUAP">
                                </div>
                                <div class="col-md-6">
                                    <label for="link_processo_suap" class="form-label">Link Processo SUAP</label>
                                    <input type="url" class="form-control" id="link_processo_suap" name="link_processo_suap" 
                                           value="<?php echo htmlspecialchars($ted['link_processo_suap'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://suap.ifms.edu.br/...">
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="data_rco" class="form-label">Data RCO</label>
                                    <input type="text" class="form-control date-field" id="data_rco" name="data_rco" 
                                           value="<?php echo $ted['data_rco'] && $ted['data_rco'] !== '0000-00-00' ? date('d/m/Y', strtotime($ted['data_rco'])) : ''; ?>" 
                                           placeholder="DD/MM/AAAA">
                                </div>
                                <div class="col-md-6">
                                    <label for="link_drive_rco" class="form-label">Link Drive Anexos RCO</label>
                                    <input type="url" class="form-control" id="link_drive_rco" name="link_drive_rco" 
                                           value="<?php echo htmlspecialchars($ted['link_drive_rco'] ?: '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://drive.google.com/... (opcional)">
                                </div>
                            </div>

                            <!-- Seção 4: Anexos -->
                            <h5 class="section-title"><i class="fas fa-paperclip me-2"></i>Anexos</h5>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="plano_trabalho_aprovado" class="form-label">Plano de Trabalho Aprovado</label>
                                    <input type="file" class="form-control" id="plano_trabalho_aprovado" name="plano_trabalho_aprovado" accept=".pdf">
                                    <?php if ($ted['plano_trabalho_aprovado']): ?>
                                        <div class="file-preview">
                                            <i class="fas fa-file-pdf text-danger me-2"></i>
                                            <a href="anexos_teds_concedidos/<?php echo $ted['plano_trabalho_aprovado']; ?>" target="_blank">
                                                <?php echo $ted['plano_trabalho_aprovado']; ?>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="limparArquivo('plano_trabalho_aprovado', 'preview_plano')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="termo_aprovado" class="form-label">Termo Aprovado</label>
                                    <input type="file" class="form-control" id="termo_aprovado" name="termo_aprovado" accept=".pdf">
                                    <?php if ($ted['termo_aprovado']): ?>
                                        <div class="file-preview">
                                            <i class="fas fa-file-pdf text-danger me-2"></i>
                                            <a href="anexos_teds_concedidos/<?php echo $ted['termo_aprovado']; ?>" target="_blank">
                                                <?php echo $ted['termo_aprovado']; ?>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="limparArquivo('termo_aprovado', 'preview_termo')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>


                            <!-- Botões -->
                            <div class="d-flex justify-content-between">
                                <a href="javascript:parent.carregarPaginaIframe('listar_concedidos_iframe.php')" class="btn btn-voltar text-white">
                                    <i class="fas fa-arrow-left"></i> Voltar
                                </a>
                                <div>
                                    <button type="submit" class="btn btn-salvar me-2">
                                        <i class="fas fa-save"></i> Salvar Alterações
                                    </button>
                                    <a href="javascript:parent.carregarPaginaIframe('listar_concedidos_iframe.php')" class="btn btn-voltar text-white">
                                        <i class="fas fa-times"></i> Cancelar
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <!-- Sistema de Notificações Elegantes -->
    <style>
        .notification-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease-out;
        }
        
        .notification-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 90%;
            overflow: hidden;
            animation: slideInUp 0.4s ease-out;
            transform: scale(1);
        }
        
        .notification-header {
            padding: 25px 30px 20px;
            text-align: center;
            position: relative;
        }
        
        .notification-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            animation: bounceIn 0.6s ease-out;
        }
        
        .notification-icon.success {
            background: linear-gradient(135deg, #28a745, #20c997);
        }
        
        .notification-icon.error {
            background: linear-gradient(135deg, #dc3545, #e74c3c);
        }
        
        .notification-title {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 10px;
            color: #2c3e50;
        }
        
        .notification-message {
            font-size: 16px;
            color: #6c757d;
            line-height: 1.5;
            margin: 0;
        }
        
        .notification-actions {
            padding: 20px 30px 30px;
            text-align: center;
        }
        
        .notification-btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .notification-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }
        
        .notification-btn:active {
            transform: translateY(0);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.1);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .notification-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 24px;
            color: #adb5bd;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .notification-close:hover {
            background: #f8f9fa;
            color: #6c757d;
        }
        
        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        
        .form-control.is-invalid:focus,
        .form-select.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Aplicar máscaras
            aplicarMascaras();
            
            // Configurar upload de arquivos
            configurarUpload();
            
            // Configurar formulário
            configurarFormulario();
            
            // Carregar opções dos selects
            carregarOpcoes();
            
            // Configurar valores atuais dos selects
            configurarValoresAtuais();
            
            // Limpar erros quando o usuário começar a digitar
            $('.form-control, .form-select').on('input change', function() {
                $(this).removeClass('is-invalid');
                $(this).siblings('.invalid-feedback').remove();
            });
        });
        
        function aplicarMascaras() {
            $('.date-field').mask('00/00/0000');
            $('.cnpj-field').mask('00.000.000/0000-00');
            $('.phone-field').mask('(00) 00000-0000');
            $('.money-field').mask('#.##0,00', {reverse: true});
        }
        
        function configurarUpload() {
            // Preview de arquivos
            $('input[type="file"]').on('change', function() {
                const file = this.files[0];
                const inputId = $(this).attr('id');
                
                console.log('Arquivo selecionado:', file);
                console.log('Input ID:', inputId);
                
                if (file) {
                    // Verificar se é PDF
                    if (file.type !== 'application/pdf') {
                        alert('Por favor, selecione apenas arquivos PDF.');
                        $(this).val('');
                        return;
                    }
                    
                    const previewId = 'preview_' + inputId;
                    let previewHtml = `
                        <div class="file-preview" id="${previewId}">
                            <i class="fas fa-file-pdf text-danger me-2"></i>
                            <span>${file.name}</span>
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="limparArquivo('${inputId}', '${previewId}')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                    
                    // Remover preview existente
                    $('#' + previewId).remove();
                    
                    // Adicionar novo preview
                    $(this).after(previewHtml);
                    
                    console.log('Preview adicionado para:', inputId);
                }
            });
        }
        
        function configurarFormulario() {
            $('#formEditarTED').on('submit', function(e) {
                e.preventDefault();
                
                const btnSubmit = $(this).find('button[type="submit"]');
                const originalText = btnSubmit.html();
                
                btnSubmit.html('<i class="fas fa-spinner fa-spin"></i> Salvando...').prop('disabled', true);
                
                const formData = new FormData(this);
                
                // Debug: verificar se há arquivos no FormData
                console.log('FormData criado:');
                for (let pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }
                
                // Verificar arquivos especificamente
                const planoFile = document.getElementById('plano_trabalho_aprovado').files[0];
                const termoFile = document.getElementById('termo_aprovado').files[0];
                
                console.log('Plano de trabalho:', planoFile);
                console.log('Termo aprovado:', termoFile);
                
                $.ajax({
                    url: 'atualizar_concedidos.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.includes('sucesso')) {
                            // Mostrar notificação toast elegante
                            showSuccessNotification('TED Atualizado!', 'O TED foi atualizado com sucesso na base de dados.', () => {
                                parent.carregarPaginaIframe('listar_concedidos_iframe.php?success=' + encodeURIComponent('TED atualizado com sucesso!'));
                            });
                        } else {
                            // Processar erro de validação sem redirecionar
                            processValidationError(response);
                        }
                    },
                    error: function() {
                        // Redirecionar com mensagem de erro na URL
                        parent.carregarPaginaIframe('listar_concedidos_iframe.php?error=' + encodeURIComponent('Erro ao atualizar TED. Tente novamente.'));
                    },
                    complete: function() {
                        btnSubmit.html(originalText).prop('disabled', false);
                    }
                });
            });
        }
        
        function limparArquivo(inputId, previewId) {
            $('#' + inputId).val('');
            $('#' + previewId).hide();
        }
        
        function processValidationError(response) {
            clearFieldErrors();
            let errorMessage = response.replace('Erro: ', '');
            if (errorMessage.includes('Preencha todos os campos obrigatórios')) {
                highlightEmptyRequiredFields();
                showErrorNotification('Campos Obrigatórios!', 'Preencha todos os campos obrigatórios marcados em vermelho.', () => {});
            } else {
                showErrorNotification('Erro ao Atualizar!', errorMessage, () => {});
            }
        }
        
        function clearFieldErrors() {
            $('.form-control, .form-select').removeClass('is-invalid');
            $('.invalid-feedback').remove();
        }
        
        function highlightEmptyRequiredFields() {
            const requiredFields = [
                'numero_termo',
                'proponente',
                'titulo_objeto',
                'situacao',
                'vigencia_inicial',
                'vigencia_final',
                'valor_firmado'
            ];
            
            requiredFields.forEach(fieldName => {
                const field = $(`[name="${fieldName}"]`);
                if (field.length && (!field.val() || field.val().trim() === '')) {
                    field.addClass('is-invalid');
                    if (field.siblings('.invalid-feedback').length === 0) {
                        const fieldLabel = field.closest('.form-group, .mb-3').find('label').text().replace('*', '').trim();
                        field.after(`<div class="invalid-feedback">O campo ${fieldLabel} é obrigatório.</div>`);
                    }
                }
            });
        }
        
        // Sistema de Notificações Elegantes
        function showSuccessNotification(title, message, callback) {
            showNotification('success', '✓', title, message, 'Continuar', callback);
        }
        
        function showErrorNotification(title, message, callback) {
            showNotification('error', '✕', title, message, 'Tentar Novamente', callback);
        }
        
        function showNotification(type, icon, title, message, buttonText, callback) {
            // Remover notificações existentes
            $('.notification-overlay').remove();
            
            const overlay = $('<div class="notification-overlay"></div>');
            const card = $(`
                <div class="notification-card">
                    <div class="notification-header">
                        <button class="notification-close">&times;</button>
                        <div class="notification-icon ${type}">${icon}</div>
                        <h3 class="notification-title">${title}</h3>
                        <p class="notification-message">${message}</p>
                    </div>
                    <div class="notification-actions">
                        <button class="notification-btn">${buttonText}</button>
                    </div>
                </div>
            `);
            
            overlay.append(card);
            $('body').append(overlay);
            
            // Eventos
            card.find('.notification-btn').click(() => {
                closeNotification(overlay);
                if (callback) callback();
            });
            
            card.find('.notification-close').click(() => {
                closeNotification(overlay);
            });
            
            overlay.click((e) => {
                if (e.target === overlay[0]) {
                    closeNotification(overlay);
                }
            });
            
            // Auto-close apenas para notificações de sucesso
            if (type === 'success') {
                setTimeout(() => {
                    if (overlay.length) {
                        closeNotification(overlay);
                        if (callback) callback();
                    }
                }, 5000);
            }
        }
        
        function closeNotification(overlay) {
            overlay.find('.notification-card').css({
                'animation': 'slideInUp 0.3s ease-in reverse'
            });
            overlay.css({
                'animation': 'fadeIn 0.3s ease-in reverse'
            });
            
            setTimeout(() => {
                overlay.remove();
            }, 300);
        }
        
        // Função para carregar opções dos selects
        function carregarOpcoes() {
            // Carregar Unidade Gestora
            carregarSelect('unidade_gestora', '#proponente');
            
            // Carregar Situação
            carregarSelect('situacao', '#situacao');
            
            // Carregar Coordenação
            carregarSelect('coordenacao', '#coordenacao');
            
            // Carregar Tipo de Aplicação
            carregarSelect('tipo_aplicacao', '#tipo_aplicacao');
            
            // Carregar Executante
            carregarSelect('executante', '#executante_ifms');
            
            // Carregar Plataforma
            carregarSelect('plataforma', '#plataforma');
        }
        
        function carregarSelect(tipo, selector) {
            console.log('Carregando select:', tipo, selector);
            
            $.ajax({
                url: 'ajax_buscar_opcoes.php',
                type: 'GET',
                data: { tipo: tipo },
                dataType: 'json',
                success: function(response) {
                    console.log('Resposta para', tipo, ':', response);
                    
                    if (response.success) {
                        const select = $(selector);
                        select.empty().append('<option value="">Selecione...</option>');
                        
                        response.data.forEach(function(item) {
                            select.append(`<option value="${item.nome}">${item.nome}</option>`);
                        });
                        
                        console.log('Opções carregadas para', tipo, ':', response.data.length, 'itens');
                        
                        // Manter valor selecionado se existir
                        const valorAtual = select.data('valor-atual');
                        if (valorAtual) {
                            select.val(valorAtual);
                            console.log('Valor atual definido para', tipo, ':', valorAtual);
                        }
                    } else {
                        console.error('Erro na resposta para', tipo, ':', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erro AJAX ao carregar opções para', tipo, ':', error);
                    console.error('Resposta:', xhr.responseText);
                }
            });
        }
        
        // Função para abrir cadastro rápido
        function abrirCadastroRapido(tipo, selector) {
            console.log('Abrindo cadastro rápido para:', tipo, selector);
            
            // Remover modal existente se houver
            $('#modalCadastroRapido').remove();
            
            const tipoFormatado = tipo.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
            
            const modal = $(`
                <div class="modal fade" id="modalCadastroRapido" tabindex="-1" aria-labelledby="modalCadastroRapidoLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalCadastroRapidoLabel">
                                    <i class="fas fa-plus me-2"></i>Adicionar ${tipoFormatado}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formCadastroRapido">
                                    <div class="mb-3">
                                        <label for="nomeRapido" class="form-label">Nome <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nomeRapido" name="nome" required placeholder="Digite o nome do ${tipoFormatado.toLowerCase()}">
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
            
            // Focar no campo de nome
            $('#modalCadastroRapido').on('shown.bs.modal', function() {
                $('#nomeRapido').focus();
            });
            
            // Permitir salvar com Enter
            $('#nomeRapido').on('keypress', function(e) {
                if (e.which === 13) {
                    salvarCadastroRapido(tipo, selector);
                }
            });
            
            // Remover modal quando fechado
            $('#modalCadastroRapido').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }
        
        function salvarCadastroRapido(tipo, selector) {
            const nome = $('#nomeRapido').val().trim();
            
            if (!nome) {
                alert('Por favor, informe o nome.');
                $('#nomeRapido').focus();
                return;
            }
            
            // Desabilitar botão durante salvamento
            const btnSalvar = $('#modalCadastroRapido .btn-primary');
            const textoOriginal = btnSalvar.html();
            btnSalvar.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Salvando...');
            
            console.log('Salvando cadastro rápido:', tipo, nome);
            
            $.ajax({
                url: `ajax_${tipo}.php`,
                type: 'POST',
                data: { 
                    acao: 'salvar',
                    action: 'salvar',
                    nome: nome,
                    ativo: 1
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Resposta do servidor:', response);
                    
                    if (response.success) {
                        $('#modalCadastroRapido').modal('hide');
                        
                        // Recarregar o select
                        carregarSelect(tipo, selector);
                        
                        // Selecionar o item recém-criado após recarregar
                        setTimeout(() => {
                            $(selector).val(nome);
                            console.log('Item selecionado:', nome, 'no select:', selector);
                        }, 1000);
                        
                        mostrarAlerta('Sucesso!', 'Item adicionado com sucesso!', 'success');
                    } else {
                        alert('Erro: ' + (response.message || 'Erro desconhecido'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erro AJAX:', xhr.responseText);
                    alert('Erro ao salvar: ' + error + '. Verifique o console para mais detalhes.');
                },
                complete: function() {
                    // Reabilitar botão
                    btnSalvar.prop('disabled', false).html(textoOriginal);
                }
            });
        }
        
        function mostrarAlerta(titulo, mensagem, tipo) {
            const alerta = $(`
                <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                    <strong>${titulo}</strong> ${mensagem}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `);
            
            $('body').prepend(alerta);
            
            setTimeout(() => {
                alerta.alert('close');
            }, 5000);
        }
        
        function configurarValoresAtuais() {
            // Valores atuais do TED
            const valoresAtuais = {
                proponente: '<?php echo htmlspecialchars($ted['proponente'] ?? '', ENT_QUOTES, 'UTF-8'); ?>',
                situacao: '<?php echo htmlspecialchars($ted['situacao_documento'] ?? '', ENT_QUOTES, 'UTF-8'); ?>',
                coordenacao: '<?php echo htmlspecialchars($ted['coordenacao'] ?? '', ENT_QUOTES, 'UTF-8'); ?>',
                tipo_aplicacao: '<?php echo htmlspecialchars($ted['tipo_aplicacao'] ?? '', ENT_QUOTES, 'UTF-8'); ?>',
                executante_ifms: '<?php echo htmlspecialchars($ted['executante_ifms'] ?? '', ENT_QUOTES, 'UTF-8'); ?>',
                plataforma: '<?php echo htmlspecialchars($ted['plataforma'] ?? '', ENT_QUOTES, 'UTF-8'); ?>'
            };
            
            console.log('Valores atuais do TED:', valoresAtuais);
            
            // Configurar valores após carregamento das opções
            setTimeout(() => {
                Object.keys(valoresAtuais).forEach(campo => {
                    const valor = valoresAtuais[campo];
                    if (valor && valor.trim() !== '') {
                        const selector = '#' + campo;
                        const select = $(selector);
                        
                        if (select.length > 0) {
                            // Aguardar as opções carregarem
                            const tentarDefinirValor = () => {
                                if (select.find('option').length > 1) { // Mais que apenas "Selecione..."
                                    select.val(valor);
                                    console.log(`Campo ${campo} definido para: ${valor}`);
                                    
                                    // Verificar se o valor foi definido corretamente
                                    if (select.val() !== valor) {
                                        console.warn(`Valor não encontrado nas opções do ${campo}:`, valor);
                                        console.log(`Opções disponíveis:`, select.find('option').map(function() { return $(this).val(); }).get());
                                        
                                        // Tentar novamente após mais tempo
                                        setTimeout(tentarDefinirValor, 1000);
                                    }
                                } else {
                                    // Ainda carregando, tentar novamente
                                    setTimeout(tentarDefinirValor, 500);
                                }
                            };
                            
                            tentarDefinirValor();
                        } else {
                            console.error(`Seletor não encontrado: ${selector}`);
                        }
                    }
                });
            }, 1000);
        }
    </script>
</body>
</html>
