<?php
require_once 'config.php';
verificarLogin();

$ted_id = intval($_GET['ted_id'] ?? 0);
$tipo = $_GET['tipo'] ?? 'recebidos'; // 'recebidos' ou 'concedidos'

if ($ted_id <= 0) {
    header('Location: index.php');
    exit;
}

// Buscar dados do TED
try {
    $pdo = conectarDB();
    $tabela = ($tipo === 'concedidos') ? 'teds_concedidos' : 'teds';
    $stmt = $pdo->prepare("SELECT * FROM {$tabela} WHERE id = ?");
    $stmt->execute([$ted_id]);
    $ted = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ted) {
        header('Location: index.php');
        exit;
    }
} catch (Exception $e) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RCO - Relatório de Cumprimento do Objeto</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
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
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .form-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .form-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 300;
        }
        
        .form-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        .form-body {
            padding: 40px;
        }
        
        .section-title {
            color: #2c3e50;
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .required {
            color: #e74c3c;
        }
        
        .form-control, .form-select {
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .char-counter {
            font-size: 0.85rem;
            color: #7f8c8d;
            text-align: right;
            margin-top: 5px;
        }
        
        .char-counter.warning {
            color: #f39c12;
        }
        
        .char-counter.danger {
            color: #e74c3c;
        }
        
        .file-upload-area {
            border: 2px dashed #bdc3c7;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            background: #f8f9fa;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .file-upload-area:hover {
            border-color: #3498db;
            background: #e3f2fd;
        }
        
        .file-upload-area.dragover {
            border-color: #27ae60;
            background: #e8f5e8;
        }
        
        .file-list {
            margin-top: 15px;
        }
        
        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 8px;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .file-item:hover {
            background: #e9ecef;
            border-color: #3498db;
        }
        
        .file-item .file-info {
            display: flex;
            align-items: center;
            flex: 1;
        }
        
        .file-item .file-info i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .file-item .file-info a {
            color: #2c3e50;
            font-weight: 500;
        }
        
        .file-item .file-info a:hover {
            color: #3498db;
        }
        
        .file-item .file-actions {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .file-item .file-remove {
            color: #e74c3c;
            cursor: pointer;
            padding: 5px;
            border: none;
            background: none;
        }
        
        .file-item .file-remove:hover {
            color: #c0392b;
        }
        
        .signature-pad {
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            background: white;
            cursor: crosshair;
        }
        
        .btn-group-custom {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn-custom {
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            border: none;
            transition: all 0.3s ease;
            min-width: 150px;
        }
        
        .btn-save {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
        }
        
        .btn-save:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }
        
        .btn-sign {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }
        
        .btn-sign:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
        }
        
        .btn-send {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }
        
        .btn-send:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .status-indicator {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .status-draft {
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }
        
        .status-saved {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-signed {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-sent {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .status-preenchimento {
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }
        
        .status-finalizado {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-assinado {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-enviado {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h1><i class="fas fa-file-alt me-3"></i>RCO - Relatório de Cumprimento do Objeto</h1>
                <p>TED: <?php echo htmlspecialchars($ted['numero_termo'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?> | <?php echo ucfirst($tipo); ?></p>
                <div id="statusIndicator" class="status-indicator status-draft">
                    <i class="fas fa-edit me-2"></i>Rascunho
                </div>
            </div>
            
            <div class="form-body">
                <form id="rcoForm" enctype="multipart/form-data">
                    <input type="hidden" id="ted_id" name="ted_id" value="<?php echo $ted_id; ?>">
                    <input type="hidden" id="tipo" name="tipo" value="<?php echo $tipo; ?>">
                    <input type="hidden" id="rco_id" name="rco_id" value="">
                    <input type="hidden" id="status" name="status" value="draft">
                    <input type="hidden" id="signature" name="signature" value="">
                    
                    <!-- Seção 1: Execução do Objeto -->
                    <div class="section-title">
                        <i class="fas fa-target me-2"></i>Execução do Objeto
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="execucao_objeto" class="form-label">
                                    Execução do Objeto <span class="required">*</span>
                                </label>
                                <select class="form-select" id="execucao_objeto" name="execucao_objeto" required>
                                    <option value="">Selecione...</option>
                                    <option value="Parcial">Parcial</option>
                                    <option value="Total">Total</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Seção 2: Atividades e Metas -->
                    <div class="section-title">
                        <i class="fas fa-tasks me-2"></i>Atividades e Metas
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="atividades_previstas" class="form-label">
                                    Atividades Previstas <span class="required">*</span>
                                </label>
                                <textarea class="form-control" id="atividades_previstas" name="atividades_previstas" 
                                          rows="4" maxlength="200" required></textarea>
                                <div class="char-counter" id="atividades_previstas_counter">0/200</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="meta_prevista" class="form-label">
                                    Meta Prevista <span class="required">*</span>
                                </label>
                                <textarea class="form-control" id="meta_prevista" name="meta_prevista" 
                                          rows="4" maxlength="200" required></textarea>
                                <div class="char-counter" id="meta_prevista_counter">0/200</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="atividades_executadas" class="form-label">
                                    Atividades Executadas <span class="required">*</span>
                                </label>
                                <textarea class="form-control" id="atividades_executadas" name="atividades_executadas" 
                                          rows="4" maxlength="200" required></textarea>
                                <div class="char-counter" id="atividades_executadas_counter">0/200</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="meta_executada" class="form-label">
                                    Meta Executada <span class="required">*</span>
                                </label>
                                <textarea class="form-control" id="meta_executada" name="meta_executada" 
                                          rows="4" maxlength="200" required></textarea>
                                <div class="char-counter" id="meta_executada_counter">0/200</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Seção 3: Dificuldades e Medidas -->
                    <div class="section-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Dificuldades e Medidas
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dificuldades" class="form-label">
                                    Dificuldades Encontradas na Execução da Descentralização
                                </label>
                                <textarea class="form-control" id="dificuldades" name="dificuldades" 
                                          rows="4" maxlength="200"></textarea>
                                <div class="char-counter" id="dificuldades_counter">0/200</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="medidas" class="form-label">
                                    Medidas Adotadas para Sanar as Dificuldades
                                </label>
                                <textarea class="form-control" id="medidas" name="medidas" 
                                          rows="4" maxlength="200"></textarea>
                                <div class="char-counter" id="medidas_counter">0/200</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Seção 4: Comentários e Executante -->
                    <div class="section-title">
                        <i class="fas fa-comments me-2"></i>Comentários e Executante
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="comentarios" class="form-label">
                                    Comentários Adicionais
                                </label>
                                <textarea class="form-control" id="comentarios" name="comentarios" 
                                          rows="4" maxlength="200"></textarea>
                                <div class="char-counter" id="comentarios_counter">0/200</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nome_executante" class="form-label">
                                    Nome do Executante do TED
                                </label>
                                <input type="text" class="form-control" id="nome_executante" name="nome_executante" 
                                       maxlength="100">
                                <div class="char-counter" id="nome_executante_counter">0/100</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cargo" class="form-label">
                                    Cargo <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="cargo" name="cargo" 
                                       maxlength="100" required>
                                <div class="char-counter" id="cargo_counter">0/100</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Seção 5: Anexos -->
                    <div class="section-title">
                        <i class="fas fa-paperclip me-2"></i>Anexos
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Anexar Arquivos (PDF e ZIP)</label>
                        <div class="file-upload-area" id="fileUploadArea">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                            <p class="mb-2">Arraste e solte arquivos aqui ou clique para selecionar</p>
                            <p class="text-muted small">Formatos aceitos: PDF, ZIP</p>
                            <input type="file" id="fileInput" name="anexos[]" multiple accept=".pdf,.zip" style="display: none;">
                        </div>
                        <div class="file-list" id="fileList"></div>
                    </div>
                    
                    <!-- Seção 6: Assinatura Digital -->
                    <div class="section-title">
                        <i class="fas fa-signature me-2"></i>Assinatura Digital
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Assinatura</label>
                        <div class="signature-pad" id="signaturePad" style="width: 100%; height: 200px;"></div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSignature">
                                <i class="fas fa-eraser me-1"></i>Limpar
                            </button>
                        </div>
                    </div>
                    
                    <!-- Botões de Ação -->
                    <div class="btn-group-custom">
                        <button type="button" class="btn btn-custom btn-save" id="btnSave">
                            <i class="fas fa-save me-2"></i>Salvar
                        </button>
                        <button type="button" class="btn btn-custom btn-sign" id="btnSign" disabled>
                            <i class="fas fa-signature me-2"></i>Assinar
                        </button>
                        <button type="button" class="btn btn-custom btn-send" id="btnSend" disabled>
                            <i class="fas fa-paper-plane me-2"></i>Enviar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Inicializar contadores de caracteres
            initializeCharCounters();
            
            // Inicializar upload de arquivos
            initializeFileUpload();
            
            // Inicializar assinatura digital
            initializeSignaturePad();
            
            // Carregar dados existentes
            loadExistingData();
            
            // Configurar eventos
            setupEventHandlers();
        });
        
        function initializeCharCounters() {
            $('textarea[maxlength], input[maxlength]').each(function() {
                const $this = $(this);
                const maxLength = parseInt($this.attr('maxlength'));
                const counterId = $this.attr('id') + '_counter';
                
                $this.on('input', function() {
                    const length = $this.val().length;
                    const $counter = $('#' + counterId);
                    
                    $counter.text(length + '/' + maxLength);
                    
                    if (length > maxLength * 0.9) {
                        $counter.addClass('danger').removeClass('warning');
                    } else if (length > maxLength * 0.8) {
                        $counter.addClass('warning').removeClass('danger');
                    } else {
                        $counter.removeClass('warning danger');
                    }
                });
            });
        }
        
        function initializeFileUpload() {
            const $uploadArea = $('#fileUploadArea');
            const $fileInput = $('#fileInput');
            const $fileList = $('#fileList');
            
            // Click para abrir seletor de arquivos
            $uploadArea.on('click', function() {
                $fileInput.click();
            });
            
            // Drag and drop
            $uploadArea.on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('dragover');
            });
            
            $uploadArea.on('dragleave', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
            });
            
            $uploadArea.on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
                
                const files = e.originalEvent.dataTransfer.files;
                handleFiles(files);
            });
            
            // Seleção de arquivos
            $fileInput.on('change', function() {
                handleFiles(this.files);
            });
            
            function handleFiles(files) {
                Array.from(files).forEach(file => {
                    if (file.type === 'application/pdf' || file.name.endsWith('.zip')) {
                        addFileToList(file);
                    } else {
                        alert('Apenas arquivos PDF e ZIP são permitidos!');
                    }
                });
            }
            
            function addFileToList(file) {
                const fileId = 'file_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
                const iconClass = file.type === 'application/pdf' ? 'fa-file-pdf' : 'fa-file-archive';
                const fileItem = $(`
                    <div class="file-item" data-file-id="${fileId}">
                        <div class="file-info">
                            <i class="fas ${iconClass}"></i>
                            <span>${file.name}</span>
                            <small class="text-muted ms-2">(${formatFileSize(file.size)})</small>
                            <small class="text-success ms-2">- Novo</small>
                        </div>
                        <div class="file-remove" onclick="removeFile('${fileId}')">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                `);
                
                $fileList.append(fileItem);
            }
        }
        
        function removeFile(fileId) {
            $(`[data-file-id="${fileId}"]`).remove();
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        function initializeSignaturePad() {
            const canvas = document.getElementById('signaturePad');
            const signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 0)',
                penColor: 'rgb(0, 0, 0)'
            });
            
            // Ajustar tamanho do canvas
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext('2d').scale(ratio, ratio);
                signaturePad.clear();
            }
            
            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();
            
            // Limpar assinatura
            $('#clearSignature').on('click', function() {
                signaturePad.clear();
            });
            
            // Salvar assinatura
            window.getSignature = function() {
                if (signaturePad.isEmpty()) {
                    return null;
                }
                return signaturePad.toDataURL();
            };
        }
        
        function loadExistingData() {
            const tedId = $('#ted_id').val();
            const tipo = $('#tipo').val();
            
            $.ajax({
                url: 'ajax_buscar_rco.php',
                type: 'GET',
                data: { ted_id: tedId, tipo: tipo },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        populateForm(response.data);
                        updateStatus(response.data.status);
                    }
                },
                error: function() {
                    console.log('Erro ao carregar dados do RCO');
                }
            });
        }
        
        function populateForm(data) {
            $('#rco_id').val(data.id || '');
            $('#execucao_objeto').val(data.execucao_objeto || '');
            $('#atividades_previstas').val(data.atividades_previstas || '');
            $('#meta_prevista').val(data.meta_prevista || '');
            $('#atividades_executadas').val(data.atividades_executadas || '');
            $('#meta_executada').val(data.meta_executada || '');
            $('#dificuldades').val(data.dificuldades || '');
            $('#medidas').val(data.medidas || '');
            $('#comentarios').val(data.comentarios || '');
            $('#nome_executante').val(data.nome_executante || '');
            $('#cargo').val(data.cargo || '');
            
            // Carregar anexos existentes
            if (data.anexos && data.anexos.length > 0) {
                loadExistingFiles(data.anexos);
            }
            
            // Atualizar contadores
            $('textarea[maxlength], input[maxlength]').trigger('input');
        }
        
        function loadExistingFiles(anexos) {
            const $fileList = $('#fileList');
            $fileList.empty();
            
            anexos.forEach((anexo) => {
                const iconClass = anexo.extensao === 'pdf' ? 'fa-file-pdf' : 'fa-file-archive';
                const iconColor = anexo.extensao === 'pdf' ? 'text-danger' : 'text-warning';
                const rcoId = $('#rco_id').val();
                
                const fileItem = $(`
                    <div class="file-item" data-anexo-id="${anexo.id}">
                        <div class="file-info">
                            <i class="fas ${iconClass} ${iconColor}"></i>
                            <a href="visualizar_anexo_rco.php?rco_id=${rcoId}&file=${anexo.nome_arquivo}" 
                               target="_blank" class="text-decoration-none">
                                <span>${anexo.nome_original}</span>
                            </a>
                            <small class="text-muted ms-2">(${formatFileSize(anexo.tamanho)})</small>
                            <small class="text-muted ms-2">- ${anexo.data_upload}</small>
                        </div>
                        <div class="file-actions">
                            <a href="visualizar_anexo_rco.php?rco_id=${rcoId}&file=${anexo.nome_arquivo}" 
                               target="_blank" class="btn btn-sm btn-outline-primary me-2" title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger" onclick="removeExistingFile(${anexo.id})" title="Remover">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                `);
                
                $fileList.append(fileItem);
            });
        }
        
        function removeExistingFile(anexoId) {
            if (confirm('Tem certeza que deseja remover este anexo?')) {
                // Marcar arquivo para remoção (será processado no backend)
                const $fileItem = $(`[data-anexo-id="${anexoId}"]`);
                $fileItem.addClass('file-to-remove');
                $fileItem.hide();
            }
        }
        
        function updateStatus(status) {
            const $indicator = $('#statusIndicator');
            const $btnSave = $('#btnSave');
            const $btnSign = $('#btnSign');
            const $btnSend = $('#btnSend');
            const $form = $('#rcoForm');
            
            $indicator.removeClass('status-draft status-saved status-signed status-sent status-preenchimento status-finalizado status-assinado status-enviado');
            
            // Verificar se deve estar em modo visualização
            const isViewMode = status === 'assinado' || status === 'enviado';
            
            if (isViewMode) {
                // Modo visualização - desabilitar todos os campos
                $form.find('input, textarea, select').prop('disabled', true);
                $form.find('button[type="button"]').prop('disabled', true);
                $('.file-upload-area').hide();
                $('.signature-pad').hide();
                $('.btn-group-custom').hide();
                
                // Mostrar mensagem de visualização
                $('.form-body').prepend(`
                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Modo Visualização:</strong> Este RCO está em modo somente leitura.
                    </div>
                `);
            } else {
                // Modo edição - habilitar campos conforme status
                $form.find('input, textarea, select').prop('disabled', false);
                $('.file-upload-area').show();
                $('.signature-pad').show();
                $('.btn-group-custom').show();
                $('.alert-info').remove();
            }
            
            switch(status) {
                case 'preenchimento':
                    $indicator.addClass('status-preenchimento').html('<i class="fas fa-edit me-2"></i>Em preenchimento');
                    $btnSave.prop('disabled', false).text('Salvar');
                    $btnSign.prop('disabled', true);
                    $btnSend.prop('disabled', true);
                    break;
                case 'finalizado':
                    $indicator.addClass('status-finalizado').html('<i class="fas fa-check-circle me-2"></i>Finalizado o preenchimento - Aguardando assinatura');
                    $btnSave.prop('disabled', true);
                    $btnSign.prop('disabled', false);
                    $btnSend.prop('disabled', true);
                    break;
                case 'assinado':
                    $indicator.addClass('status-assinado').html('<i class="fas fa-signature me-2"></i>RCO assinado aguardando envio para PROAD');
                    $btnSave.prop('disabled', true);
                    $btnSign.prop('disabled', true);
                    $btnSend.prop('disabled', false);
                    break;
                case 'enviado':
                    $indicator.addClass('status-enviado').html('<i class="fas fa-paper-plane me-2"></i>Enviado para análise e demais procedimentos pela PROAD');
                    $btnSave.prop('disabled', true);
                    $btnSign.prop('disabled', true);
                    $btnSend.prop('disabled', true);
                    break;
            }
        }
        
        function setupEventHandlers() {
            // Salvar/Finalizar
            $('#btnSave').on('click', function() {
                if ($(this).text() === 'Finalizar') {
                    saveRCO('finalizado');
                } else {
                    saveRCO('preenchimento');
                }
            });
            
            // Assinar
            $('#btnSign').on('click', function() {
                const signature = getSignature();
                if (!signature) {
                    alert('Por favor, assine o documento primeiro.');
                    return;
                }
                $('#signature').val(signature);
                saveRCO('assinado');
            });
            
            // Enviar
            $('#btnSend').on('click', function() {
                saveRCO('enviado');
            });
        }
        
        function saveRCO(status) {
            const formData = new FormData($('#rcoForm')[0]);
            formData.append('status', status);
            
            // Coletar arquivos marcados para remoção
            const filesToRemove = [];
            $('.file-to-remove').each(function() {
                const anexoId = $(this).data('anexo-id');
                if (anexoId !== undefined) {
                    filesToRemove.push(anexoId);
                }
            });
            
            if (filesToRemove.length > 0) {
                formData.append('files_to_remove', JSON.stringify(filesToRemove));
            }
            
            $.ajax({
                url: 'ajax_salvar_rco.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#rco_id').val(response.data.id);
                        updateStatus(status);
                        
                        // Limpar arquivos removidos da interface
                        $('.file-to-remove').remove();
                        
                        if (status === 'preenchimento') {
                            alert('RCO salvo com sucesso!');
                        } else if (status === 'finalizado') {
                            alert('RCO finalizado com sucesso!');
                        } else if (status === 'assinado') {
                            alert('RCO assinado com sucesso!');
                        } else if (status === 'enviado') {
                            alert('RCO enviado com sucesso!');
                        }
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao salvar RCO. Tente novamente.');
                }
            });
        }
    </script>
</body>
</html>
