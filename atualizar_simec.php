<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar SIMEC</title>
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
            background: linear-gradient(45deg, #e74c3c, #c0392b);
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
        .form-control:focus {
            border-color: #e74c3c;
            box-shadow: 0 0 0 0.2rem rgba(231, 76, 60, 0.25);
        }
        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .upload-area:hover {
            border-color: #e74c3c;
            background-color: #f8f9fa;
        }
        .upload-area.dragover {
            border-color: #e74c3c;
            background-color: #fff5f5;
        }
        .file-info {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.5rem;
            margin-top: 0.5rem;
        }
        .progress-container {
            display: none;
            margin-top: 20px;
        }
        .log-container {
            display: none;
            margin-top: 20px;
            max-height: 300px;
            overflow-y: auto;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 15px;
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
                            <i class="fas fa-sync me-2"></i>Atualizar SIMEC
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Informações sobre o processo -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Sobre o Processo</h6>
                            <p class="mb-0">Este processo irá comparar os dados do arquivo SIMEC com a tabela TEDs do banco de dados e atualizar as seguintes informações:</p>
                            <ul class="mb-0 mt-2">
                                <li><strong>Situação do Documento:</strong> Atualizada com base no campo "situação documento" do arquivo</li>
                                <li><strong>Vigência Inicial:</strong> Atualizada com base no campo "vigência inicial" do arquivo</li>
                                <li><strong>Vigência Final:</strong> Atualizada com base no campo "vigência fim" do arquivo</li>
                            </ul>
                            <p class="mb-0 mt-2"><strong>Nota:</strong> Apenas termos que já existem na tabela TEDs serão atualizados.</p>
                            <div class="mt-3 p-2 bg-light rounded">
                                <small><strong>Informações importantes:</strong></small>
                                <ul class="mb-0 mt-1 small">
                                    <li>O arquivo será renomeado com a data do upload</li>
                                    <li>Após o processamento, o arquivo será marcado como "_processado_" + data</li>
                                    <li>Arquivos já processados não podem ser reprocessados</li>
                                    <li>Os arquivos são salvos na pasta "arquivo_simec_atualizar" para reprocessamento em caso de erro</li>
                                </ul>
                            </div>
                        </div>

                        <form id="formAtualizarSimec" enctype="multipart/form-data">
                            <div class="upload-area" id="uploadArea">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <h5>Selecione o arquivo SIMEC</h5>
                                <p class="text-muted">Arraste e solte o arquivo aqui ou clique para selecionar</p>
                                <p class="text-muted"><small>Apenas arquivos .xls são aceitos</small></p>
                                <input type="file" class="form-control d-none" id="arquivoSimec" name="arquivoSimec" accept=".xls">
                            </div>
                            
                            <div id="fileInfo" class="file-info" style="display: none;">
                                <i class="fas fa-file-excel text-success me-2"></i>
                                <strong>Arquivo selecionado:</strong> 
                                <span id="fileName"></span>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removerArquivo()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <!-- Progress Bar -->
                            <div class="progress-container">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Processando arquivo...</span>
                                    <span id="progressText">0%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                         id="progressBar" role="progressbar" style="width: 0%"></div>
                                </div>
                            </div>

                            <!-- Log Container -->
                            <div class="log-container" id="logContainer">
                                <h6><i class="fas fa-list me-2"></i>Log do Processamento</h6>
                                <div id="logContent"></div>
                            </div>

                            <!-- Botões -->
                            <div class="d-flex justify-content-between mt-4">
                                <div>
                                    <button type="button" class="btn btn-secondary me-2" onclick="voltarDashboard()">
                                        <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                                    </button>
                                </div>
                                <button type="submit" class="btn btn-custom" id="btnProcessar" disabled>
                                    <i class="fas fa-sync me-2"></i>Processar Arquivo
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
            configurarUpload();
            configurarFormulario();
        });

        function configurarUpload() {
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('arquivoSimec');
            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            const btnProcessar = document.getElementById('btnProcessar');

            // Click no upload area
            uploadArea.addEventListener('click', () => fileInput.click());

            // Drag and drop
            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    processarArquivoSelecionado(files[0]);
                }
            });

            // Seleção de arquivo
            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    processarArquivoSelecionado(e.target.files[0]);
                }
            });

            function processarArquivoSelecionado(file) {
                // Validar extensão
                const allowedExtensions = ['xls'];
                const fileExtension = file.name.split('.').pop().toLowerCase();
                
                if (!allowedExtensions.includes(fileExtension)) {
                    showNotification('Por favor, selecione apenas arquivos .xls', 'error');
                    return;
                }

                // Mostrar informações do arquivo
                fileName.textContent = file.name;
                fileInfo.style.display = 'block';
                btnProcessar.disabled = false;
            }
        }

        function configurarFormulario() {
            $('#formAtualizarSimec').on('submit', function(e) {
                e.preventDefault();
                
                const fileInput = document.getElementById('arquivoSimec');
                if (!fileInput.files.length) {
                    showNotification('Por favor, selecione um arquivo', 'error');
                    return;
                }

                processarArquivo();
            });
        }

        function processarArquivo() {
            const formData = new FormData(document.getElementById('formAtualizarSimec'));
            
            // Mostrar progress bar
            document.querySelector('.progress-container').style.display = 'block';
            document.querySelector('.log-container').style.display = 'block';
            document.getElementById('btnProcessar').disabled = true;
            
            // Simular progresso
            let progress = 0;
            const progressInterval = setInterval(() => {
                progress += Math.random() * 10;
                if (progress > 90) progress = 90;
                
                document.getElementById('progressBar').style.width = progress + '%';
                document.getElementById('progressText').textContent = Math.round(progress) + '%';
            }, 200);

            $.ajax({
                url: 'processar_simec.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    clearInterval(progressInterval);
                    document.getElementById('progressBar').style.width = '100%';
                    document.getElementById('progressText').textContent = '100%';
                    
                    setTimeout(() => {
                        if (response.success) {
                            showNotification('Arquivo processado com sucesso!', 'success');
                            mostrarLogProcessamento(response.log);
                            
                            // Mostrar informações do arquivo processado
                            if (response.arquivoProcessado) {
                                adicionarInfoArquivoProcessado(response.arquivoProcessado, response.totalProcessados, response.totalAtualizados);
                            }
                        } else {
                            showNotification('Erro ao processar arquivo: ' + response.message, 'error');
                        }
                        
                        document.getElementById('btnProcessar').disabled = false;
                        document.querySelector('.progress-container').style.display = 'none';
                    }, 1000);
                },
                error: function() {
                    clearInterval(progressInterval);
                    showNotification('Erro ao processar arquivo', 'error');
                    document.getElementById('btnProcessar').disabled = false;
                    document.querySelector('.progress-container').style.display = 'none';
                }
            });
        }

        function mostrarLogProcessamento(log) {
            const logContent = document.getElementById('logContent');
            logContent.innerHTML = '';
            
            log.forEach(item => {
                const div = document.createElement('div');
                div.className = `alert alert-${item.type === 'success' ? 'success' : item.type === 'warning' ? 'warning' : 'info'} alert-sm`;
                div.innerHTML = `<i class="fas fa-${item.type === 'success' ? 'check' : item.type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>${item.message}`;
                logContent.appendChild(div);
            });
        }

        function adicionarInfoArquivoProcessado(nomeArquivo, totalProcessados, totalAtualizados) {
            const logContent = document.getElementById('logContent');
            
            const divInfo = document.createElement('div');
            divInfo.className = 'alert alert-success alert-sm mt-3';
            divInfo.innerHTML = `
                <h6><i class="fas fa-file-check me-2"></i>Arquivo Processado com Sucesso</h6>
                <p class="mb-1"><strong>Arquivo:</strong> ${nomeArquivo}</p>
                <p class="mb-1"><strong>Total Processados:</strong> ${totalProcessados}</p>
                <p class="mb-0"><strong>Total Atualizados:</strong> ${totalAtualizados}</p>
                <small class="text-muted">O arquivo foi salvo na pasta "arquivo_simec_atualizar" e pode ser reprocessado se necessário.</small>
            `;
            logContent.appendChild(divInfo);
        }

        function removerArquivo() {
            document.getElementById('arquivoSimec').value = '';
            document.getElementById('fileInfo').style.display = 'none';
            document.getElementById('btnProcessar').disabled = true;
        }

        function voltarDashboard() {
            parent.location.reload();
        }

        function showNotification(message, type = 'info') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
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
            
            toast.querySelector('.toast-header i').className = iconClass;
            toast.querySelector('.toast-header').className = `toast-header ${headerClass}`;
            toastMessage.textContent = message;
            
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
        }
    </script>
</body>
</html>
