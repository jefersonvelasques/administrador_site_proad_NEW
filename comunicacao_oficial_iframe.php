<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';

try {
    $pdo = conectarDB();
    $stmt = $pdo->query("SELECT * FROM com_oficial ORDER BY publicacao DESC");
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $res = [];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comunicação Oficial</title>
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
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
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
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .btn-custom:hover {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
            transform: translateY(-2px);
        }
        .btn-warning {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            border: none;
        }
        .btn-danger {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            border: none;
        }
        .btn-info {
            background: linear-gradient(45deg, #3498db, #2980b9);
            border: none;
        }
        .table-responsive {
            width: 100% !important;
            overflow-x: auto !important;
            max-width: 100% !important;
        }
        .dataTables_wrapper {
            overflow-x: hidden !important;
            width: 100% !important;
        }
        .container-fluid {
            max-width: 100% !important;
            padding: 0 15px !important;
        }
        #tabela-comunicacao th,
        #tabela-comunicacao td {
            word-wrap: break-word !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .badge {
            font-size: 0.8rem;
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
    <div class="container-fluid" style="width: 100%; max-width: 100%; padding: 0;">
        <!-- Cabeçalho com título e botões -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><i class="fas fa-envelope me-2"></i>Comunicação Oficial</h4>
            <div>
                <button class="btn btn-secondary me-2" onclick="voltarDashboard()">
                    <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
                </button>
                <button class="btn btn-custom" onclick="cadastrar()">
                    <i class="fas fa-plus me-2"></i>Cadastrar Nova
                </button>
            </div>
        </div>

        <!-- DataTable -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Lista de Comunicações Oficiais
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabela-comunicacao" class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nº</th>
                                <th>Tipo</th>
                                <th>Emitente</th>
                                <th>Assunto</th>
                                <th>Publicação</th>
                                <th>Documento</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($res)): ?>
                                <?php for ($i = 0; $i < count($res); $i++): ?>
                                    <?php
                                    $numero = $res[$i]['numero'];
                                    $tipo = $res[$i]['tipo'];
                                    $emitente = $res[$i]['emitente'];
                                    $assunto = $res[$i]['assunto'];
                                    $publicacao = $res[$i]['publicacao'];
                                    $linkdoc = $res[$i]['linkdoc'];
                                    $linkredirect = $res[$i]['linkredirect'];
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($numero, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><span class="badge bg-primary"><?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?></span></td>
                                        <td><?php echo htmlspecialchars($emitente, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars(substr($assunto, 0, 50) . (strlen($assunto) > 50 ? '...' : ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($publicacao)); ?></td>
                                        <td>
                                            <?php if ($linkdoc): 
                                                $extension = strtolower(pathinfo($linkdoc, PATHINFO_EXTENSION));
                                                $iconClass = 'fas fa-file';
                                                $btnClass = 'btn-outline-secondary';
                                                $btnText = strtoupper($extension);
                                                
                                                switch($extension) {
                                                    case 'pdf':
                                                        $iconClass = 'fas fa-file-pdf';
                                                        $btnClass = 'btn-outline-danger';
                                                        break;
                                                    case 'html':
                                                        $iconClass = 'fas fa-file-code';
                                                        $btnClass = 'btn-outline-success';
                                                        break;
                                                    case 'xlsx':
                                                        $iconClass = 'fas fa-file-excel';
                                                        $btnClass = 'btn-outline-success';
                                                        break;
                                                }
                                            ?>
                                                <a href="anexos_comunicação/<?php echo htmlspecialchars($linkdoc, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-sm <?php echo $btnClass; ?>">
                                                    <i class="<?php echo $iconClass; ?> me-1"></i><?php echo $btnText; ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">Não informado</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-info btn-sm me-1" onclick="mostrar(<?php echo $res[$i]['id']; ?>)" title="Mostrar">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-warning btn-sm me-1" onclick="editar(<?php echo $res[$i]['id']; ?>)" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="excluir(<?php echo $res[$i]['id']; ?>)" title="Excluir">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">Nenhuma comunicação oficial encontrada</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            // Verificar se jQuery e DataTable estão carregados
            if (typeof $ !== 'undefined' && $.fn.DataTable) {
                // Aguardar um pouco para garantir que o DOM está pronto
                setTimeout(function() {
                    $('#tabela-comunicacao').DataTable({
                        responsive: true,
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                        },
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                        order: [[4, 'desc']], // Ordenar por data de publicação
                        columnDefs: [
                            { width: "10%", targets: 0 }, // Nº
                            { width: "12%", targets: 1 }, // Tipo
                            { width: "15%", targets: 2 }, // Emitente
                            { width: "30%", targets: 3 }, // Assunto
                            { width: "10%", targets: 4 }, // Publicação
                            { width: "13%", targets: 5 }, // Documento
                            { width: "10%", targets: 6, orderable: false }   // Ações
                        ]
                    });
                }, 100);
            } else {
                console.error('jQuery ou DataTable não carregados');
            }
        });

        function voltarDashboard() {
            // Voltar para o dashboard principal
            parent.location.reload();
        }

        function cadastrar() {
            window.location.href = 'cadastrar_comunicacao.php';
        }

        function editar(id) {
            window.location.href = 'editar_comunicacao.php?id=' + id;
        }

        function excluir(id) {
            if (confirm('Tem certeza que deseja excluir esta comunicação oficial?')) {
                $.ajax({
                    url: 'ajax_excluir_comunicacao.php',
                    type: 'POST',
                    data: { id: id },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showToast('Comunicação oficial excluída com sucesso!', 'success');
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            showToast('Erro ao excluir: ' + response.message, 'error');
                        }
                    },
                    error: function() {
                        showToast('Erro ao excluir comunicação oficial', 'error');
                    }
                });
            }
        }

        function mostrar(id) {
            $.ajax({
                url: 'ajax_mostrar_comunicacao.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        mostrarModalDetalhes(response.data);
                    } else {
                        showToast('Erro ao carregar dados: ' + response.message, 'error');
                    }
                },
                error: function() {
                    showToast('Erro ao carregar dados da comunicação oficial', 'error');
                }
            });
        }

        function mostrarModalDetalhes(dados) {
            const modalHtml = `
                <div class="modal fade" id="modalDetalhes" tabindex="-1">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title"><i class="fas fa-envelope me-2"></i>Detalhes da Comunicação Oficial</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <!-- Informações Básicas -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informações Básicas</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>Número:</strong> <span class="badge bg-primary">${dados.numero}</span></p>
                                                <p><strong>Tipo:</strong> ${dados.tipo}</p>
                                                <p><strong>Emitente:</strong> ${dados.emitente}</p>
                                                <p><strong>Data de Publicação:</strong> ${dados.publicacao}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Assunto -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-file-alt me-2"></i>Assunto</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>Assunto:</strong> ${dados.assunto}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Documentos -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-paperclip me-2"></i>Documentos</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>Documento:</strong> 
                                                    ${dados.linkdoc !== 'Não informado' ? 
                                                        (() => {
                                                            const extension = dados.linkdoc.split('.').pop().toLowerCase();
                                                            let iconClass = 'fas fa-file';
                                                            let btnClass = 'btn-outline-secondary';
                                                            let btnText = extension.toUpperCase();
                                                            
                                                            switch(extension) {
                                                                case 'pdf':
                                                                    iconClass = 'fas fa-file-pdf';
                                                                    btnClass = 'btn-outline-danger';
                                                                    break;
                                                                case 'html':
                                                                    iconClass = 'fas fa-file-code';
                                                                    btnClass = 'btn-outline-success';
                                                                    break;
                                                                case 'xlsx':
                                                                    iconClass = 'fas fa-file-excel';
                                                                    btnClass = 'btn-outline-success';
                                                                    break;
                                                            }
                                                            
                                                            return `<a href="anexos_comunicação/${dados.linkdoc}" target="_blank" class="btn btn-sm ${btnClass}">
                                                                <i class="${iconClass} me-1"></i>Visualizar ${btnText}
                                                            </a>`;
                                                        })() : 
                                                        dados.linkdoc
                                                    }
                                                </p>
                                                <p><strong>Link Redirecionamento:</strong> 
                                                    ${dados.linkredirect !== 'Não informado' ? 
                                                        `<a href="${dados.linkredirect}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-external-link-alt me-1"></i>Abrir Link
                                                        </a>` : 
                                                        dados.linkredirect
                                                    }
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Informações do Sistema -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-cog me-2"></i>Informações do Sistema</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>ID:</strong> ${dados.id}</p>
                                                <p><strong>Última Atualização:</strong> ${dados.data_atualizacao}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Fechar
                                </button>
                                <button type="button" class="btn btn-warning" onclick="editar(${dados.id})">
                                    <i class="fas fa-edit me-2"></i>Editar Comunicação
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('#modalDetalhes').remove();
            $('body').append(modalHtml);
            const modal = new bootstrap.Modal(document.getElementById('modalDetalhes'));
            modal.show();
        }


        function showToast(message, type = 'info') {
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