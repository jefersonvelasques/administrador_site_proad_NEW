<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';
verificarLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Gerenciar Restrições</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 15px;
            background: #f8f9fa;
            overflow-x: hidden;
            min-height: 100vh;
            width: 100%;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: linear-gradient(45deg, #34495e, #162b40);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        
        .btn-custom {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-edit {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            border: none;
            color: white;
        }
        
        .btn-delete {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            border: none;
            color: white;
        }
        
        .btn-resolver {
            background: linear-gradient(45deg, #3498db, #2980b9);
            border: none;
            color: white;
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
        
        .file-upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            pointer-events: auto !important;
            z-index: 1;
        }
        
        .file-upload-area:hover {
            border-color: #3498db;
            background-color: #f8f9fa;
        }
        
        .file-upload-area.dragover {
            border-color: #3498db;
            background-color: #e3f2fd;
        }
        
        #fileInput {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }
        
        .file-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px;
            margin: 5px 0;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .file-list-item .file-name {
            flex: 1;
            margin-right: 10px;
        }
        
        .file-list-item .file-remove {
            cursor: pointer;
            color: #e74c3c;
        }
        
        .file-list-item .file-remove:hover {
            color: #c0392b;
        }
        
        .table td:last-child {
            white-space: nowrap !important;
        }
        
        .badge {
            font-size: 0.9rem;
            padding: 6px 12px;
        }
        
        /* Toggle Switch Moderno para Pendente */
        .toggle-pendente {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }
        
        .toggle-option {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            position: relative;
            overflow: hidden;
        }
        
        .toggle-option:hover {
            border-color: #adb5bd;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .toggle-option.active {
            border-color: #28a745;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        .toggle-option.active.pendente-sim {
            border-color: #28a745;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        .toggle-option.active.pendente-nao {
            border-color: #dc3545;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        .toggle-option.disabled {
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
            background: #f8f9fa !important;
            border-color: #dee2e6 !important;
            color: #6c757d !important;
        }
        
        .toggle-option.disabled.active {
            opacity: 0.8;
        }
        
        .toggle-option i {
            margin-right: 5px;
        }
        
        .toggle-option.active i {
            animation: pulse 0.5s ease;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-ban me-2"></i>Gerenciar Restrições
                            </h4>
                            <div>
                                <button class="btn btn-light me-2" id="btnNovo">
                                    <i class="fas fa-plus me-2"></i>Nova Restrição
                                </button>
                                <button class="btn btn-secondary" id="btnVoltar">
                                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Filtros -->
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <label for="filtroPendente" class="form-label small">Filtrar por Pendente:</label>
                                <select class="form-select form-select-sm" id="filtroPendente" style="max-width: 150px;">
                                    <option value="">Todos</option>
                                    <option value="SIM">SIM</option>
                                    <option value="NÃO">NÃO</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabelaRestricoes">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Documento SIAFI</th>
                                        <th>Código</th>
                                        <th>Detalhamento</th>
                                    <th>Data Restrição</th>
                                    <th>Pendente</th>
                                    <th>Data Registro</th>
                                    <th>Anexos</th>
                                    <th>Resolução</th>
                                    <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dados serão carregados via DataTable -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Adicionar/Editar -->
    <div class="modal fade" id="modalRestricao" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo">Nova Restrição</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formRestricao" enctype="multipart/form-data">
                        <input type="hidden" id="restricao_id" name="id">
                        <input type="hidden" id="modo_resolucao" name="modo_resolucao" value="0">
                        <input type="hidden" id="codigo_restricao_hidden" name="codigo_restricao_hidden">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="documento_SIAFI" class="form-label">Documento SIAFI <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="documento_SIAFI" name="documento_SIAFI" maxlength="20" required style="text-transform: uppercase;">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="codigo_restricao" class="form-label">Código de Restrição <span class="text-danger">*</span></label>
                                <select class="form-select" id="codigo_restricao" name="codigo_restricao" required>
                                    <option value="">Selecione...</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="detalhamento" class="form-label">Detalhamento <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="detalhamento" name="detalhamento" rows="3" maxlength="200" required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="data_restricao" class="form-label">Data da Restrição <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="data_restricao" name="data_restricao" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Pendente <span class="text-danger">*</span></label>
                            <div class="toggle-pendente" id="togglePendente">
                                <div class="toggle-option pendente-sim active" data-value="SIM" id="toggleSim">
                                    <i class="fas fa-exclamation-circle"></i> SIM
                                </div>
                                <div class="toggle-option pendente-nao" data-value="NÃO" id="toggleNao">
                                    <i class="fas fa-check-circle"></i> NÃO
                                </div>
                            </div>
                            <input type="hidden" id="pendente" name="pendente" value="SIM" required>
                        </div>
                        
                        <div class="mb-3" id="div_resolucao" style="display: none;">
                            <label for="resolucao_restricao" class="form-label">Resolução da Restrição <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="resolucao_restricao" name="resolucao_restricao" rows="3" maxlength="200"></textarea>
                        </div>
                        
                        <div class="mb-3" id="div_data_resolucao" style="display: none;">
                            <label for="data_resolucao" class="form-label">Data de Resolução <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="data_resolucao" name="data_resolucao">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Anexos (PDF)</label>
                            <div class="file-upload-area" id="fileUploadArea">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                <p class="mb-1">Arraste e solte arquivos PDF aqui ou clique para selecionar</p>
                                <p class="text-muted small">Apenas arquivos PDF são permitidos</p>
                                <input type="file" id="fileInput" name="anexos[]" multiple accept=".pdf">
                            </div>
                            <div class="file-list mt-2" id="fileList"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-custom" onclick="salvarRestricao()">Salvar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Visualizar Resolução -->
    <div class="modal fade" id="modalResolucao" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>Resolução da Restrição
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Data de Resolução:</label>
                        <p id="modalResolucaoData" class="text-muted"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Resolução:</label>
                        <div id="modalResolucaoTexto" class="p-3 bg-light border rounded" style="min-height: 100px; white-space: pre-wrap; word-wrap: break-word;"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    
    <script>
        let table;
        let selectedFiles = [];
        
        $(document).ready(function() {
            console.log('Página carregada');
            
            // Carregar códigos de restrição
            carregarCodigosRestricao();
            
            // Inicializar DataTable
            table = $('#tabelaRestricoes').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: 'ajax_datatables_restricao.php',
                    type: 'POST',
                    data: function(d) {
                        // Adicionar filtro de pendente
                        d.filtro_pendente = $('#filtroPendente').val();
                    }
                },
                dom: 'Bfrtip',
                buttons: [
                    {
                        text: '<i class="fas fa-file-excel me-1"></i> Excel',
                        className: 'btn btn-success btn-sm',
                        action: function(e, dt, node, config) {
                            const searchValue = $('.dataTables_filter input').val() || '';
                            const filtroPendente = $('#filtroPendente').val() || '';
                            let url = 'exportar_excel_restricao.php?';
                            if (searchValue) {
                                url += 'search=' + encodeURIComponent(searchValue) + '&';
                            }
                            if (filtroPendente) {
                                url += 'filtro_pendente=' + encodeURIComponent(filtroPendente);
                            }
                            window.open(url, '_blank');
                        }
                    },
                    {
                        text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        action: function(e, dt, node, config) {
                            const searchValue = $('.dataTables_filter input').val() || '';
                            const filtroPendente = $('#filtroPendente').val() || '';
                            let url = 'exportar_pdf_restricao.php?';
                            if (searchValue) {
                                url += 'search=' + encodeURIComponent(searchValue) + '&';
                            }
                            if (filtroPendente) {
                                url += 'filtro_pendente=' + encodeURIComponent(filtroPendente);
                            }
                            window.open(url, '_blank');
                        }
                    }
                ],
                columns: [
                    { data: 'id' },
                    { data: 'documento_SIAFI' },
                    { 
                        data: 'codigo_restricao',
                        render: function(data, type, row) {
                            return data + ' - ' + row.titulo_codigo;
                        }
                    },
                    { data: 'detalhamento' },
                    { data: 'data_restricao' },
                    { 
                        data: 'pendente',
                        render: function(data, type, row) {
                            // A cor já vem formatada do servidor, apenas retornar
                            return data;
                        },
                        createdCell: function(td, cellData, rowData, row, col) {
                            // Aplicar cor de fundo na célula baseado no valor
                            if (rowData.pendente && rowData.pendente.includes('SIM')) {
                                $(td).css('background-color', '#ffebee');
                            } else if (rowData.pendente && rowData.pendente.includes('NÃO')) {
                                $(td).css('background-color', '#e8f5e9');
                            }
                        }
                    },
                    { data: 'data_registro' },
                    {
                        data: 'anexos',
                        orderable: false,
                        render: function(data, type, row) {
                            if (!data || data === '' || data === '[]') {
                                return '<span class="text-muted">-</span>';
                            }
                            let anexos = [];
                            try {
                                anexos = JSON.parse(data);
                            } catch(e) {
                                // Se não for JSON, tratar como string única
                                anexos = [data];
                            }
                            
                            if (!Array.isArray(anexos) || anexos.length === 0) {
                                return '<span class="text-muted">-</span>';
                            }
                            
                            let links = '';
                            anexos.forEach(function(anexo, index) {
                                const url = 'anexos_restricao/' + anexo;
                                links += `<a href="${url}" target="_blank" class="btn btn-sm btn-outline-primary me-1 mb-1" title="${anexo}">
                                    <i class="fas fa-file-pdf"></i> ${index + 1}
                                </a>`;
                            });
                            return links;
                        }
                    },
                    {
                        data: 'resolucao_restricao',
                        orderable: false,
                        render: function(data, type, row) {
                            if (!data || data.trim() === '') {
                                return '<span class="text-muted">-</span>';
                            }
                            const dataResolucao = row.data_resolucao || '';
                            // Escapar caracteres especiais para JavaScript
                            const textoEscapado = (data || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/\n/g, '\\n').replace(/\r/g, '\\r');
                            return `
                                <button class="btn btn-sm btn-outline-info" onclick="mostrarResolucao(${row.id})" title="Ver Resolução">
                                    <i class="fas fa-eye"></i> Resolução
                                </button>
                            `;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function(data, type, row) {
                            // Verificar se pendente = NÃO (já resolvido)
                            const pendenteValor = row.pendente_valor || '';
                            const isResolvido = pendenteValor === 'NÃO';
                            
                            const btnEditar = isResolvido ? '' : `
                                <button class="btn btn-edit btn-sm me-1" onclick="editarRestricao(${row.id})" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                            `;
                            const btnResolver = isResolvido ? '' : `
                                <button class="btn btn-resolver btn-sm me-1" onclick="resolverRestricao(${row.id})" title="Resolver">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            `;
                            const btnExcluir = isResolvido ? '' : `
                                <button class="btn btn-delete btn-sm" onclick="excluirRestricao(${row.id})" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            `;
                            return `
                                ${btnEditar}
                                ${btnResolver}
                                ${btnExcluir}
                            `;
                        }
                    }
                ],
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                },
                responsive: false,
                scrollX: true
            });
            
            // Event listeners
            $('#btnNovo').on('click', function() {
                adicionarRestricao();
            });
            
            $('#btnVoltar').on('click', function() {
                if (window.parent) {
                    window.parent.location.reload();
                } else {
                    window.location.href = 'principal.php';
                }
            });
            
            // Converter documento SIAFI para maiúsculas
            $('#documento_SIAFI').on('input', function() {
                $(this).val($(this).val().toUpperCase());
            });
            
            // Controle do campo pendente (Toggle Switch)
            $('.toggle-option').on('click', function() {
                if ($(this).hasClass('disabled') || $(this).prop('disabled')) {
                    return;
                }
                
                const value = $(this).data('value');
                $('.toggle-option').removeClass('active');
                $(this).addClass('active');
                $('#pendente').val(value);
                
                // Trigger change para atualizar campos de resolução
                $('#pendente').trigger('change');
            });
            
            // Controle do campo pendente (hidden input)
            $('#pendente').on('change', function() {
                const pendente = $(this).val();
                if (pendente === 'NÃO') {
                    $('#div_resolucao').show();
                    $('#div_data_resolucao').show();
                    $('#resolucao_restricao').prop('required', true);
                    $('#data_resolucao').prop('required', true);
                } else {
                    $('#div_resolucao').hide();
                    $('#div_data_resolucao').hide();
                    $('#resolucao_restricao').prop('required', false);
                    $('#data_resolucao').prop('required', false);
                    $('#resolucao_restricao').val('');
                    $('#data_resolucao').val('');
                }
            });
            
            // Inicializar upload de arquivos
            initializeFileUpload();
            
            // Filtro de pendente
            $('#filtroPendente').on('change', function() {
                table.ajax.reload();
            });
            
            // Reabilitar campos quando modal for fechado
            $('#modalRestricao').on('hidden.bs.modal', function() {
                $('#documento_SIAFI').prop('readonly', false).prop('disabled', false);
                $('#codigo_restricao').prop('disabled', false);
                $('#codigo_restricao_hidden').val(''); // Limpar campo hidden
                $('#detalhamento').prop('readonly', false).prop('disabled', false);
                $('#data_restricao').prop('readonly', false).prop('disabled', false);
                $('.toggle-option').removeClass('disabled');
            });
        });
        
        function carregarCodigosRestricao() {
            $.ajax({
                url: 'ajax_buscar_codigos_restricao.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const select = $('#codigo_restricao');
                        select.empty();
                        select.append('<option value="">Selecione...</option>');
                        response.data.forEach(function(codigo) {
                            select.append(`<option value="${codigo.codigo}">${codigo.codigo} - ${codigo.titulo}</option>`);
                        });
                    }
                },
                error: function() {
                    console.error('Erro ao carregar códigos de restrição');
                }
            });
        }
        
        function adicionarRestricao() {
            $('#modalTitulo').text('Nova Restrição');
            $('#formRestricao')[0].reset();
            $('#restricao_id').val('');
            $('#modo_resolucao').val('0');
            
            // Reabilitar todos os campos
            $('#documento_SIAFI').prop('readonly', false).prop('disabled', false);
            $('#codigo_restricao').prop('disabled', false);
            $('#codigo_restricao_hidden').val(''); // Limpar campo hidden
            $('#detalhamento').prop('readonly', false).prop('disabled', false);
            $('#data_restricao').prop('readonly', false).prop('disabled', false);
            
            // Resetar toggle pendente
            $('.toggle-option').removeClass('active disabled');
            $('#toggleSim').addClass('active');
            $('#pendente').val('SIM');
            $('.toggle-option').addClass('disabled');
            
            $('#div_resolucao').hide();
            $('#div_data_resolucao').hide();
            $('#resolucao_restricao').prop('required', false);
            $('#data_resolucao').prop('required', false);
            
            // Limpar arquivos selecionados e input file
            selectedFiles = [];
            const $fileInput = $('#fileInput');
            if ($fileInput.length > 0 && $fileInput[0]) {
                $fileInput[0].value = ''; // Limpar input file completamente
            }
            atualizarListaArquivos();
            
            $('#modalRestricao').modal('show');
            
            // Reinicializar upload após modal abrir
            setTimeout(function() {
                initializeFileUpload();
            }, 300);
        }
        
        function editarRestricao(id) {
            $.ajax({
                url: 'ajax_restricao.php',
                type: 'GET',
                data: { action: 'buscar', id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        
                        // Verificar se já está resolvido (pendente = NÃO)
                        if (data.pendente === 'NÃO') {
                            alert('Esta restrição já foi resolvida e não pode ser editada.');
                            return;
                        }
                        
                        $('#modalTitulo').text('Editar Restrição');
                        $('#restricao_id').val(data.id);
                        $('#modo_resolucao').val('0');
                        $('#documento_SIAFI').val(data.documento_SIAFI);
                        $('#codigo_restricao').val(data.codigo_restricao);
                        $('#detalhamento').val(data.detalhamento);
                        $('#data_restricao').val(data.data_restricao);
                        
                        // Reabilitar campos na edição (não na resolução)
                        $('#documento_SIAFI').prop('readonly', false).prop('disabled', false);
                        $('#codigo_restricao').prop('disabled', false);
                        $('#codigo_restricao_hidden').val(''); // Limpar campo hidden na edição
                        $('#detalhamento').prop('readonly', false).prop('disabled', false);
                        $('#data_restricao').prop('readonly', false).prop('disabled', false);
                        
                        // Atualizar toggle pendente e DESABILITAR
                        $('.toggle-option').removeClass('active disabled');
                        if (data.pendente === 'SIM') {
                            $('#toggleSim').addClass('active');
                        } else {
                            $('#toggleNao').addClass('active');
                        }
                        $('.toggle-option').addClass('disabled');
                        $('#pendente').val(data.pendente);
                        
                        // Ocultar campos de resolução na edição
                        $('#div_resolucao').hide();
                        $('#div_data_resolucao').hide();
                        $('#resolucao_restricao').val('').prop('required', false);
                        $('#data_resolucao').val('').prop('required', false);
                        
                        // Carregar anexos existentes (evitar duplicação)
                        selectedFiles = [];
                        if (data.anexos && Array.isArray(data.anexos) && data.anexos.length > 0) {
                            // Remover duplicatas
                            const anexosUnicos = [...new Set(data.anexos)];
                            anexosUnicos.forEach(function(anexo) {
                                if (anexo && anexo.trim() !== '') {
                                    selectedFiles.push({
                                        name: anexo,
                                        existing: true
                                    });
                                }
                            });
                        }
                        atualizarListaArquivos();
                        
                        $('#modalRestricao').modal('show');
                        
                        // Reinicializar upload após modal abrir
                        setTimeout(function() {
                            initializeFileUpload();
                        }, 300);
                    }
                },
                error: function() {
                    alert('Erro ao buscar restrição');
                }
            });
        }
        
        function resolverRestricao(id) {
            $.ajax({
                url: 'ajax_restricao.php',
                type: 'GET',
                data: { action: 'buscar', id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        $('#modalTitulo').text('Resolver Restrição');
                        $('#restricao_id').val(data.id);
                        $('#modo_resolucao').val('1');
                        
                        // Preencher campos e tornar READONLY (não disabled, pois disabled não envia no formulário)
                        $('#documento_SIAFI').val(data.documento_SIAFI).prop('readonly', true);
                        $('#codigo_restricao').val(data.codigo_restricao).prop('disabled', true);
                        $('#codigo_restricao_hidden').val(data.codigo_restricao); // Campo hidden para enviar valor quando select estiver disabled
                        $('#detalhamento').val(data.detalhamento).prop('readonly', true);
                        $('#data_restricao').val(data.data_restricao).prop('readonly', true);
                        
                        // Atualizar toggle pendente: alterar para NÃO e desabilitar SIM
                        $('.toggle-option').removeClass('active disabled');
                        $('#toggleNao').addClass('active');
                        $('#toggleSim').addClass('disabled'); // Desabilitar apenas SIM
                        $('#pendente').val('NÃO');
                        
                        // Mostrar campos de resolução
                        $('#div_resolucao').show();
                        $('#div_data_resolucao').show();
                        $('#resolucao_restricao').val(data.resolucao_restricao || '').prop('required', true);
                        $('#data_resolucao').val(data.data_resolucao || '').prop('required', true);
                        
                        // Carregar anexos existentes
                        selectedFiles = [];
                        if (data.anexos && Array.isArray(data.anexos) && data.anexos.length > 0) {
                            // Remover duplicatas
                            const anexosUnicos = [...new Set(data.anexos)];
                            anexosUnicos.forEach(function(anexo) {
                                if (anexo && anexo.trim() !== '') {
                                    selectedFiles.push({
                                        name: anexo,
                                        existing: true
                                    });
                                }
                            });
                        }
                        atualizarListaArquivos();
                        
                        $('#modalRestricao').modal('show');
                        
                        // Reinicializar upload após modal abrir
                        setTimeout(function() {
                            initializeFileUpload();
                        }, 300);
                    }
                },
                error: function() {
                    alert('Erro ao buscar restrição');
                }
            });
        }
        
        function salvarRestricao() {
            const form = $('#formRestricao')[0];
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            const formData = new FormData(form);
            formData.append('action', 'salvar');
            
            // Se codigo_restricao estiver disabled, usar o valor do hidden
            if ($('#codigo_restricao').prop('disabled')) {
                formData.set('codigo_restricao', $('#codigo_restricao_hidden').val());
            }
            
            // Adicionar apenas arquivos novos (não existentes) ao FormData
            // Usar um Set para evitar duplicatas baseado no nome do arquivo
            const filesToSend = new Set();
            selectedFiles.forEach(function(item) {
                if (!item.existing && item.file) {
                    // Usar nome + tamanho como chave única para evitar duplicatas
                    const fileKey = item.file.name + '_' + item.file.size;
                    if (!filesToSend.has(fileKey)) {
                        filesToSend.add(fileKey);
                        formData.append('anexos[]', item.file);
                    }
                }
            });
            
            $.ajax({
                url: 'ajax_restricao.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modalRestricao').modal('hide');
                        table.ajax.reload();
                        alert(response.message);
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao salvar restrição');
                }
            });
        }
        
        function excluirRestricao(id) {
            if (confirm('Tem certeza que deseja excluir esta restrição?')) {
                $.ajax({
                    url: 'ajax_restricao.php',
                    type: 'POST',
                    data: { action: 'excluir', id: id },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            table.ajax.reload();
                            alert(response.message);
                        } else {
                            alert('Erro: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Erro ao excluir restrição');
                    }
                });
            }
        }
        
        function initializeFileUpload() {
            const $uploadArea = $('#fileUploadArea');
            const $fileInput = $('#fileInput');
            
            // Garantir que o input está visível e funcional
            $fileInput.css({
                'position': 'absolute',
                'width': '100%',
                'height': '100%',
                'top': '0',
                'left': '0',
                'opacity': '0',
                'cursor': 'pointer',
                'z-index': '2'
            });
            
            // Click na área de upload
            $uploadArea.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $fileInput.trigger('click');
            });
            
            // Prevenir que o click no input propague
            $fileInput.on('click', function(e) {
                e.stopPropagation();
            });
            
            // Drag and drop
            $uploadArea.on('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('dragover');
            });
            
            $uploadArea.on('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('dragover');
            });
            
            $uploadArea.on('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('dragover');
                
                const files = e.originalEvent.dataTransfer.files;
                if (files && files.length > 0) {
                    handleFiles(files);
                }
            });
            
            // Mudança no input file
            $fileInput.on('change', function(e) {
                e.stopPropagation();
                if (this.files && this.files.length > 0) {
                    handleFiles(this.files);
                }
            });
        }
        
        function handleFiles(files) {
            if (!files || files.length === 0) {
                return;
            }
            
            // Usar Set para rastrear arquivos já processados (nome + tamanho como chave única)
            const processedFiles = new Set();
            selectedFiles.forEach(function(item) {
                if (!item.existing && item.file) {
                    const key = item.file.name + '_' + item.file.size + '_' + item.file.lastModified;
                    processedFiles.add(key);
                }
            });
            
            Array.from(files).forEach(file => {
                if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
                    // Verificar se o arquivo já não foi adicionado (usar nome + tamanho + lastModified como chave única)
                    const fileKey = file.name + '_' + file.size + '_' + file.lastModified;
                    
                    if (!processedFiles.has(fileKey)) {
                        processedFiles.add(fileKey);
                        selectedFiles.push({
                            file: file,
                            name: file.name,
                            existing: false
                        });
                    }
                } else {
                    alert('Apenas arquivos PDF são permitidos!');
                }
            });
            
            atualizarListaArquivos();
            
            // Atualizar input file
            const $fileInput = $('#fileInput');
            const dt = new DataTransfer();
            selectedFiles.forEach(function(item) {
                if (!item.existing && item.file) {
                    dt.items.add(item.file);
                }
            });
            if ($fileInput.length > 0 && $fileInput[0]) {
                $fileInput[0].files = dt.files;
            }
        }
        
        function atualizarListaArquivos() {
            const $fileList = $('#fileList');
            $fileList.empty();
            
            if (selectedFiles.length === 0) {
                return;
            }
            
            selectedFiles.forEach(function(item, index) {
                const $item = $('<div class="file-list-item"></div>');
                $item.append(`<span class="file-name"><i class="fas fa-file-pdf me-2"></i>${item.name}</span>`);
                $item.append(`<span class="file-remove" onclick="removerArquivo(${index})"><i class="fas fa-times"></i></span>`);
                $fileList.append($item);
            });
        }
        
        function removerArquivo(index) {
            selectedFiles.splice(index, 1);
            atualizarListaArquivos();
            
            // Atualizar input file apenas com arquivos novos (não existentes)
            const $fileInput = $('#fileInput');
            const dt = new DataTransfer();
            selectedFiles.forEach(function(item) {
                if (!item.existing && item.file) {
                    dt.items.add(item.file);
                }
            });
            if ($fileInput.length > 0 && $fileInput[0]) {
                $fileInput[0].files = dt.files;
            }
        }
        
        function mostrarResolucao(id) {
            $.ajax({
                url: 'ajax_restricao.php',
                type: 'GET',
                data: { action: 'buscar', id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const data = response.data;
                        const resolucao = data.resolucao_restricao || '';
                        const dataResolucao = data.data_resolucao || '';
                        
                        // Formatar data
                        let dataFormatada = '-';
                        if (dataResolucao) {
                            const dataObj = new Date(dataResolucao + 'T00:00:00');
                            dataFormatada = dataObj.toLocaleDateString('pt-BR');
                        }
                        
                        $('#modalResolucaoData').text(dataFormatada);
                        $('#modalResolucaoTexto').text(resolucao || 'Sem resolução informada.');
                        
                        $('#modalResolucao').modal('show');
                    } else {
                        alert('Erro ao buscar resolução');
                    }
                },
                error: function() {
                    alert('Erro ao buscar resolução');
                }
            });
        }
    </script>
</body>
</html>

