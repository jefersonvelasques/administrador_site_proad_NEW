<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';

try {
    $pdo = conectarDB();
    $stmt = $pdo->query("SELECT * FROM ted_recebidos ORDER BY data_recebimento DESC");
    $teds = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $teds = [];
    $erro = "Erro ao carregar dados: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TED RECEBIDOS - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
        }
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-top: -30px;
            position: relative;
            z-index: 10;
        }
        .btn-admin {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            color: white;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-admin:hover {
            transform: scale(1.05);
            color: white;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .status-pendente {
            background: #fff3cd;
            color: #856404;
        }
        .status-processado {
            background: #d1edff;
            color: #0c5460;
        }
        .status-rejeitado {
            background: #f8d7da;
            color: #721c24;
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
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-chart-line me-2"></i><?php echo SITE_NAME; ?>
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link btn btn-admin" href="login.php">
                    <i class="fas fa-user-shield me-1"></i>Administrador
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-5 mb-3">
                <i class="fas fa-download me-3"></i>TED RECEBIDOS
            </h1>
            <p class="lead">Consulta pública de TEDs recebidos pelo sistema</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="table-container">
                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $erro; ?>
                    </div>
                <?php else: ?>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3>Lista de TEDs Recebidos</h3>
                        <span class="badge bg-primary fs-6"><?php echo count($teds); ?> registro(s)</span>
                    </div>

                    <div class="table-responsive">
                        <table id="tabelaTeds" class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Número TED</th>
                                    <th>Data Recebimento</th>
                                    <th>Valor</th>
                                    <th>Remetente</th>
                                    <th>Status</th>
                                    <th>Descrição</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($teds)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                            Nenhum TED recebido encontrado
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($teds as $ted): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($ted['numero_ted'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                            <td><?php echo date('d/m/Y', strtotime($ted['data_recebimento'])); ?></td>
                                            <td><strong>R$ <?php echo number_format($ted['valor'], 2, ',', '.'); ?></strong></td>
                                            <td><?php echo htmlspecialchars($ted['remetente'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td>
                                                <span class="status-badge status-<?php echo $ted['status']; ?>">
                                                    <?php echo ucfirst($ted['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($ted['descricao'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>SISPROAD - 2025 - Desenvolvido pela DIRCC</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            console.log('Inicializando DataTable...');
            console.log('Tabela encontrada:', $('#tabelaTeds').length);
            
            // Aguardar um pouco para garantir que o DOM esteja pronto
            setTimeout(function() {
                try {
                    $('#tabelaTeds').DataTable({
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                        },
                        pageLength: 10,
                        order: [[1, 'desc']],
                        responsive: true,
                        autoWidth: false,
                        scrollX: false,
                        dom: 'lfrtip',
                        columnDefs: [
                            { orderable: false, targets: [5] }
                        ],
                        initComplete: function() {
                            console.log('DataTable inicializado com sucesso!');
                            // Adicionar placeholder ao campo de pesquisa
                            $('.dataTables_filter input').attr('placeholder', 'Pesquisar TEDs...');
                            console.log('Campo de pesquisa encontrado:', $('.dataTables_filter input').length);
                        }
                    });
                } catch (error) {
                    console.error('Erro ao inicializar DataTable:', error);
                }
            }, 100);
        });
    </script>
</body>
</html>
