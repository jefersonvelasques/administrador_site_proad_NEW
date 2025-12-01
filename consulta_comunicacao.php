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
    <title>Consulta - Comunicação Oficial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        .header-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .card-header {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .btn-custom {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .btn-custom:hover {
            background: linear-gradient(45deg, #c0392b, #e74c3c);
            color: white;
            transform: translateY(-2px);
        }
        .btn-info {
            background: linear-gradient(45deg, #3498db, #2980b9);
            border: none;
        }
        .table-responsive {
            width: 100% !important;
            overflow-x: auto !important;
            max-width: 100% !important;
            -webkit-overflow-scrolling: touch !important;
        }
        .dataTables_wrapper {
            overflow-x: auto !important;
            width: 100% !important;
        }
        .container-fluid {
            max-width: 100% !important;
            padding: 0 15px !important;
        }
        #tabela-comunicacao {
            min-width: 1000px !important; /* Largura mínima para evitar corte */
        }
        .container {
            max-width: 100% !important;
            padding-left: 15px !important;
            padding-right: 15px !important;
        }
        .card {
            overflow-x: auto !important;
        }
        #tabela-comunicacao th,
        #tabela-comunicacao td {
            word-wrap: break-word !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        
        /* Larguras específicas das colunas */
        #tabela-comunicacao th:nth-child(1),
        #tabela-comunicacao td:nth-child(1) {
            width: 8% !important; /* Nº */
        }
        #tabela-comunicacao th:nth-child(2),
        #tabela-comunicacao td:nth-child(2) {
            width: 12% !important; /* Tipo */
        }
        #tabela-comunicacao th:nth-child(3),
        #tabela-comunicacao td:nth-child(3) {
            width: 18% !important; /* Emitente */
        }
        #tabela-comunicacao th:nth-child(4),
        #tabela-comunicacao td:nth-child(4) {
            width: 35% !important; /* Assunto */
        }
        #tabela-comunicacao th:nth-child(5),
        #tabela-comunicacao td:nth-child(5) {
            width: 9% !important; /* Publicação */
        }
        #tabela-comunicacao th:nth-child(6),
        #tabela-comunicacao td:nth-child(6) {
            width: 10% !important; /* Documento */
        }
        .badge {
            font-size: 0.8rem;
        }
        .back-button {
            background: linear-gradient(45deg, #95a5a6, #7f8c8d);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .back-button:hover {
            background: linear-gradient(45deg, #7f8c8d, #95a5a6);
            color: white;
            transform: translateY(-2px);
        }
        .footer-sisproad {
            background-color: #000000;
            color: #ffffff;
            text-align: center;
            padding: 15px 0;
            margin-top: 30px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="header-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 mb-0">
                        <i class="fas fa-envelope me-3 text-danger"></i>
                        Comunicação Oficial
                    </h1>
                    <p class="lead mt-2 mb-0">Consulte os documentos oficiais do IFMS</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php" class="btn back-button">
                        <i class="fas fa-arrow-left me-2"></i>Voltar ao Início
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- DataTable -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-list me-2"></i>Lista de Comunicações Oficiais
                </h4>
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
                                    </tr>
                                <?php endfor; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Nenhuma comunicação oficial encontrada</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Rodapé SISPROAD -->
    <div class="footer-sisproad">
        <div class="container">
            <p class="mb-0">SISPROAD - 2025 - Desenvolvido pela DIRCC</p>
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
                        scrollX: true,
                        autoWidth: false,
                        columnDefs: [
                            { width: "8%", targets: 0 }, // Nº
                            { width: "12%", targets: 1 }, // Tipo
                            { width: "18%", targets: 2 }, // Emitente
                            { width: "35%", targets: 3 }, // Assunto
                            { width: "9%", targets: 4 }, // Publicação
                            { width: "10%", targets: 5 }, // Documento
                        ]
                    });
                }, 100);
            } else {
                console.error('jQuery ou DataTable não carregados');
            }
        });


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
