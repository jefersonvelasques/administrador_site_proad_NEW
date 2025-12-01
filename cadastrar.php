<?php
/**
 * Página de Cadastro de TEDs
 * Sistema Profissional com Máscaras
 */

require_once 'config.php';
verificarPermissao('criar', 'ted_recebidos');

$pag = 'teds';

if(@$teds == 'ocultar'){
    echo "<script>window.location='../index.php'</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar TED Recebidos - SISPROAD - MÓDULO CONSULTA PÚBLICA</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/teds.css">
    
    <style>
        .cadastro-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .cadastro-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .form-section h4 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .form-control {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 10px 12px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        /* Campos com máscara de data */
        .date-field {
            text-align: center;
            font-weight: 500;
        }
        
        /* Campos com máscara monetária */
        .currency-field {
            text-align: right;
            font-weight: 500;
            color: #2c3e50;
        }
        
        /* Campo com máscara SUAP */
        .suap-field {
            text-align: center;
            font-family: 'Courier New', monospace;
            font-weight: 500;
        }
        
        .btn-cadastrar {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-cadastrar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
        
        .btn-voltar {
            background: linear-gradient(135deg, #6c757d, #495057);
            border: none;
            padding: 10px 25px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .btn-voltar:hover {
            transform: translateY(-1px);
        }
        
        /* Estilos para campos com erro */
        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
        }
        
        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }
        
        .form-control.is-invalid:focus,
        .form-select.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        
        .upload-area {
            border: 2px dashed #ced4da;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .upload-area:hover {
            border-color: #007bff;
            background-color: #f8f9fa;
        }
        
        .upload-area.dragover {
            border-color: #007bff;
            background-color: #e3f2fd;
        }
        
        .file-preview {
            margin-top: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            display: none;
        }
        
        .required {
            color: #dc3545;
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
    <div class="cadastro-container">
        <!-- Cabeçalho -->
        <div class="cadastro-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-file-contract"></i> Cadastrar Novo TED Recebido</h1>
                    <p class="mb-0">Preencha os dados do Termo de Execução Descentralizada</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="javascript:parent.carregarPaginaIframe('listar_recebidos_iframe.php')" class="btn btn-voltar text-white">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                </div>
            </div>
        </div>

        <form id="formCadastro" enctype="multipart/form-data">
            <input type="hidden" id="id" name="id">
            
            <!-- Seção 1: Dados Básicos -->
            <div class="form-section">
                <h4><i class="fas fa-info-circle"></i> Dados Básicos</h4>
                <div class="row">
                    <div class="col-md-3">
                        <label for="numero_termo" class="form-label">Número TED <span class="required">*</span></label>
                        <input type="text" class="form-control" id="numero_termo" name="numero_termo" placeholder="Número do TED" required>
                    </div>
                    <div class="col-md-3">
                        <label for="numero_siafi" class="form-label">Número SIAFI</label>
                        <input type="text" class="form-control" id="numero_siafi" name="numero_siafi" placeholder="Número SIAFI">
                    </div>
                    <div class="col-md-6">
                        <label for="concedente" class="form-label">Unidade Gestora/Concedente <span class="required">*</span></label>
                        <div class="input-group">
                            <select class="form-control" name="concedente" id="concedente" required>
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('unidade_gestora', '#concedente')" title="Adicionar nova unidade gestora">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="titulo_objeto_despesa" class="form-label">Título Objeto da Despesa <span class="required">*</span></label>
                        <input type="text" class="form-control" id="titulo_objeto_despesa" name="titulo_objeto_despesa" placeholder="Título do objeto da despesa" required>
                    </div>
                    <div class="col-md-6">
                        <label for="situacao_documento" class="form-label">Situação Documento <span class="required">*</span></label>
                        <div class="input-group">
                            <select class="form-control" name="situacao_documento" id="situacao_documento" required>
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('situacao', '#situacao_documento')" title="Adicionar nova situação">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção 2: Dados Operacionais -->
            <div class="form-section">
                <h4><i class="fas fa-cogs"></i> Dados Operacionais</h4>
                <div class="row">
                    <div class="col-md-6">
                        <label for="coordenacao" class="form-label">Coordenação</label>
                        <div class="input-group">
                            <select class="form-control" name="coordenacao" id="coordenacao">
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('coordenacao', '#coordenacao')" title="Adicionar nova coordenação">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="tipo_aplicacao" class="form-label">Tipo de Aplicação</label>
                        <div class="input-group">
                            <select class="form-control" name="tipo_aplicacao" id="tipo_aplicacao">
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('tipo_aplicacao', '#tipo_aplicacao')" title="Adicionar novo tipo de aplicação">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="executante_ifms" class="form-label">Executante/Proponente <span class="required">*</span></label>
                        <div class="input-group">
                            <select class="form-control" name="executante_ifms" id="executante_ifms" required>
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('executante', '#executante_ifms')" title="Adicionar novo executante">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="plataforma" class="form-label">Plataforma</label>
                        <div class="input-group">
                            <select class="form-control" name="plataforma" id="plataforma">
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('plataforma', '#plataforma')" title="Adicionar nova plataforma">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção 3: Vigência e Valores -->
            <div class="form-section">
                <h4><i class="fas fa-calendar-alt"></i> Vigência e Valores</h4>
                <div class="row">
                    <div class="col-md-3">
                        <label for="vigencia_inicial" class="form-label">Vigência Inicial <span class="required">*</span></label>
                        <input type="text" class="form-control date-field" id="vigencia_inicial" name="vigencia_inicial" placeholder="DD/MM/AAAA" required>
                    </div>
                    <div class="col-md-3">
                        <label for="vigencia_final" class="form-label">Vigência Final <span class="required">*</span></label>
                        <input type="text" class="form-control date-field" id="vigencia_final" name="vigencia_final" placeholder="DD/MM/AAAA" required>
                    </div>
                    <div class="col-md-3">
                        <label for="valor_firmado" class="form-label">Valor Firmado <span class="required">*</span></label>
                        <input type="text" class="form-control currency-field" id="valor_firmado" name="valor_firmado" placeholder="0,00" required>
                    </div>
                    <div class="col-md-3">
                        <label for="valor_executado" class="form-label">Valor Executado</label>
                        <input type="text" class="form-control currency-field" id="valor_executado" name="valor_executado" placeholder="0,00">
                    </div>
                </div>
            </div>

            <!-- Seção 4: Processo SUAP -->
            <div class="form-section">
                <h4><i class="fas fa-file-alt"></i> Processo SUAP</h4>
                <div class="row">
                    <div class="col-md-6">
                        <label for="processo_suap" class="form-label">Processo SUAP</label>
                        <input type="text" class="form-control suap-field" id="processo_suap" name="processo_suap" placeholder="00000.000000.0000-00">
                    </div>
                    <div class="col-md-6">
                        <label for="link_processo_suap" class="form-label">Link Processo SUAP</label>
                        <input type="url" class="form-control" id="link_processo_suap" name="link_processo_suap" placeholder="https://suap.ifms.edu.br/...">
                    </div>
                </div>
            </div>

            <!-- Seção 5: Fiscais -->
            <div class="form-section">
                <h4><i class="fas fa-users"></i> Fiscais</h4>
                <div class="row">
                    <div class="col-md-4">
                        <label for="fiscal_ted" class="form-label">Fiscal TED</label>
                        <input type="text" class="form-control" id="fiscal_ted" name="fiscal_ted" placeholder="Nome do fiscal">
                    </div>
                    <div class="col-md-4">
                        <label for="fiscal_ted_suplente" class="form-label">Fiscal TED Suplente</label>
                        <input type="text" class="form-control" id="fiscal_ted_suplente" name="fiscal_ted_suplente" placeholder="Nome do fiscal suplente">
                    </div>
                    <div class="col-md-4">
                        <label for="portaria_fiscal" class="form-label">Portaria Fiscal</label>
                        <input type="text" class="form-control" id="portaria_fiscal" name="portaria_fiscal" placeholder="Número da portaria">
                    </div>
                </div>
            </div>

            <!-- Seção 6: RCO -->
            <div class="form-section">
                <h4><i class="fas fa-clipboard-check"></i> RCO (Relatório de Cumprimento de Objeto)</h4>
                <div class="row">
                    <div class="col-md-3">
                        <label for="data_rco" class="form-label">Data RCO</label>
                        <input type="text" class="form-control date-field" id="data_rco" name="data_rco" placeholder="DD/MM/AAAA">
                    </div>
                    <div class="col-md-9">
                        <label for="link_drive_rco" class="form-label">Link Drive Anexos RCO</label>
                        <input type="url" class="form-control" id="link_drive_rco" name="link_drive_rco" placeholder="https://drive.google.com/... (opcional)">
                    </div>
                </div>
            </div>

            <!-- Seção 7: Anexos -->
            <div class="form-section">
                <h4><i class="fas fa-paperclip"></i> Anexos</h4>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Plano de Trabalho Aprovado</label>
                        <div class="upload-area" onclick="document.getElementById('plano_trabalho_aprovado').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                            <p class="mb-0">Clique para selecionar arquivo PDF</p>
                            <small class="text-muted">Apenas arquivos PDF são aceitos</small>
                        </div>
                        <input type="file" id="plano_trabalho_aprovado" name="plano_trabalho_aprovado" accept=".pdf" style="display: none;">
                        <div id="preview_plano" class="file-preview"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">TED Aprovado</label>
                        <div class="upload-area" onclick="document.getElementById('termo_aprovado').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                            <p class="mb-0">Clique para selecionar arquivo PDF</p>
                            <small class="text-muted">Apenas arquivos PDF são aceitos</small>
                        </div>
                        <input type="file" id="termo_aprovado" name="termo_aprovado" accept=".pdf" style="display: none;">
                        <div id="preview_termo" class="file-preview"></div>
                    </div>
                </div>
            </div>

            <!-- Botões -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-cadastrar text-white me-3">
                    <i class="fas fa-save"></i> Cadastrar TED
                </button>
                <a href="javascript:parent.carregarPaginaIframe('listar_recebidos_iframe.php')" class="btn btn-voltar text-white">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>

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
    </style>

    <!-- Scripts -->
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
            carregarOpcoesSelects();
        });
        
        function aplicarMascaras() {
            // Máscaras de data
            $('#vigencia_inicial, #vigencia_final, #data_rco').mask('00/00/0000');
            
            // Máscaras monetárias
            $('#valor_firmado, #valor_executado').mask('#.##0,00', { reverse: true });
            
            // Máscara de processo SUAP
            $('#processo_suap').mask('00000.000000.0000-00');
            
            console.log('✅ Máscaras aplicadas com sucesso!');
        }
        
        function carregarOpcoesSelects() {
            // Carregar Unidade Gestora
            carregarSelect('unidade_gestora', '#concedente');
            
            // Carregar Situação
            carregarSelect('situacao', '#situacao_documento');
            
            // Carregar Coordenação
            carregarSelect('coordenacao', '#coordenacao');
            
            // Carregar Executante
            carregarSelect('executante', '#executante_ifms');
            
            // Carregar Tipo de Aplicação
            carregarSelect('tipo_aplicacao', '#tipo_aplicacao');
            
            // Carregar Plataforma
            carregarSelect('plataforma', '#plataforma');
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
        
        function configurarUpload() {
            // Upload do plano de trabalho
            $('#plano_trabalho_aprovado').on('change', function() {
                const file = this.files[0];
                if (file) {
                    if (file.type === 'application/pdf') {
                        $('#preview_plano').html(`
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <span>${file.name}</span>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="limparArquivo('plano_trabalho_aprovado', 'preview_plano')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `).show();
                    } else {
                        alert('Apenas arquivos PDF são permitidos!');
                        this.value = '';
                    }
                }
            });
            
            // Upload do termo aprovado
            $('#termo_aprovado').on('change', function() {
                const file = this.files[0];
                if (file) {
                    if (file.type === 'application/pdf') {
                        $('#preview_termo').html(`
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <span>${file.name}</span>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="limparArquivo('termo_aprovado', 'preview_termo')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `).show();
                    } else {
                        alert('Apenas arquivos PDF são permitidos!');
                        this.value = '';
                    }
                }
            });
        }
        
        function configurarFormulario() {
            $('#formCadastro').on('submit', function(e) {
                e.preventDefault();
                
                // Mostrar loading
                const btnSubmit = $(this).find('button[type="submit"]');
                const originalText = btnSubmit.html();
                btnSubmit.html('<i class="fas fa-spinner fa-spin"></i> Salvando...').prop('disabled', true);
                
                // Enviar dados
                const formData = new FormData(this);
                
                $.ajax({
                    url: 'salvar.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.includes('sucesso')) {
                            // Mostrar notificação toast elegante
                            showSuccessNotification('TED Cadastrado!', 'O TED foi cadastrado com sucesso na base de dados.', () => {
                                parent.carregarPaginaIframe('listar_recebidos_iframe.php?success=' + encodeURIComponent('TED cadastrado com sucesso!'));
                            });
                        } else {
                            // Processar erro de validação sem recarregar a página
                            processValidationError(response);
                        }
                    },
                    error: function() {
                        // Mostrar erro de conexão sem recarregar a página
                        showErrorNotification('Erro de Conexão!', 'Erro ao conectar com o servidor. Verifique sua conexão e tente novamente.', () => {
                            // Não fazer nada, manter na página
                        });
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
        
        // Sistema de Notificações Elegantes
        function showSuccessNotification(title, message, callback) {
            showNotification('success', '✓', title, message, 'Continuar', callback);
        }
        
        function showErrorNotification(title, message, callback) {
            showNotification('error', '✕', title, message, 'Tentar Novamente', callback);
        }
        
        function processValidationError(response) {
            // Limpar erros anteriores
            clearFieldErrors();
            
            // Extrair mensagem de erro
            let errorMessage = response.replace('Erro: ', '');
            
            // Se for erro de campos obrigatórios, destacar campos vazios
            if (errorMessage.includes('Preencha todos os campos obrigatórios')) {
                highlightEmptyRequiredFields();
                showErrorNotification('Campos Obrigatórios!', 'Preencha todos os campos obrigatórios marcados em vermelho.', () => {
                    // Não fazer nada, manter na página
                });
            } else {
                // Outros tipos de erro
                showErrorNotification('Erro ao Cadastrar!', errorMessage, () => {
                    // Não fazer nada, manter na página
                });
            }
        }
        
        function clearFieldErrors() {
            // Remover classes de erro de todos os campos
            $('.form-control, .form-select').removeClass('is-invalid');
            $('.invalid-feedback').remove();
        }
        
        function highlightEmptyRequiredFields() {
            // Lista de campos obrigatórios para TEDs recebidos
            const requiredFields = [
                'numero_termo',
                'titulo_objeto_despesa',
                'situacao_documento',
                'vigencia_inicial',
                'vigencia_final',
                'valor_firmado',
                'concedente',
                'executante_ifms'
            ];
            
            requiredFields.forEach(fieldName => {
                const field = $(`[name="${fieldName}"]`);
                if (field.length && (!field.val() || field.val().trim() === '')) {
                    field.addClass('is-invalid');
                    
                    // Adicionar mensagem de erro se não existir
                    if (field.siblings('.invalid-feedback').length === 0) {
                        const fieldLabel = field.closest('.form-group, .mb-3').find('label').text().replace('*', '').trim();
                        field.after(`<div class="invalid-feedback">O campo ${fieldLabel} é obrigatório.</div>`);
                    }
                }
            });
        }
        
        // Limpar erros quando o usuário começar a digitar
        $(document).ready(function() {
            $('.form-control, .form-select').on('input change', function() {
                $(this).removeClass('is-invalid');
                $(this).siblings('.invalid-feedback').remove();
            });
        });
        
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
                        
                        mostrarAlerta('Sucesso!', 'Item adicionado com sucesso!', 'success');
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao salvar. Tente novamente.');
                }
            });
        }
    </script>
</body>
</html>
