<?php
require_once 'config.php';
verificarLogin();

$sucesso = '';
$erro = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero_ted = trim($_POST['numero_ted'] ?? '');
    $data_recebimento = $_POST['data_recebimento'] ?? '';
    $valor = str_replace(',', '.', str_replace('.', '', $_POST['valor'] ?? '0'));
    $remetente = trim($_POST['remetente'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status = $_POST['status'] ?? 'pendente';
    
    if (empty($numero_ted) || empty($data_recebimento) || empty($valor) || empty($remetente)) {
        $erro = 'Por favor, preencha todos os campos obrigatórios.';
    } else {
        try {
            $pdo = conectarDB();
            $stmt = $pdo->prepare("INSERT INTO ted_recebidos (numero_ted, data_recebimento, valor, remetente, descricao, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$numero_ted, $data_recebimento, $valor, $remetente, $descricao, $status]);
            $sucesso = 'TED recebido cadastrado com sucesso!';
        } catch (Exception $e) {
            $erro = 'Erro ao cadastrar TED: ' . $e->getMessage();
        }
    }
}

// Buscar TEDs
try {
    $pdo = conectarDB();
    $stmt = $pdo->query("SELECT * FROM ted_recebidos ORDER BY data_recebimento DESC");
    $teds = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $teds = [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar TED RECEBIDOS - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .sidebar .nav-link.active {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
        }
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-logout {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .btn-logout:hover {
            color: white;
            transform: scale(1.05);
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
        
        /* Responsividade para mobile */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                width: 250px;
                height: 100vh;
                z-index: 1000;
                transition: left 0.3s ease;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .table-responsive {
                font-size: 0.85rem;
            }
            
            .btn-sm {
                padding: 0.25rem 0.4rem;
                font-size: 0.75rem;
            }
            
            .btn-group-mobile {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }
            
            .btn-group-mobile .btn {
                margin: 1px 0;
            }
        }
        
        @media (max-width: 576px) {
            .container-fluid {
                padding: 10px;
            }
            
            .card {
                margin-bottom: 15px;
            }
            
            .table-responsive {
                font-size: 0.8rem;
            }
            
            .btn-sm {
                padding: 0.2rem 0.3rem;
                font-size: 0.7rem;
            }
        }
        
        /* Estilo para coluna de ações responsiva */
        .actions-column {
            white-space: nowrap;
        }
        
        .actions-dropdown {
            display: none;
        }
        
        @media (max-width: 768px) {
            .actions-buttons {
                display: none;
            }
            
            .actions-dropdown {
                display: inline-block;
            }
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
    <!-- Botão de menu mobile -->
    <button class="btn btn-primary d-md-none position-fixed" id="menuToggle" style="top: 10px; left: 10px; z-index: 1001;">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <h4 class="text-center mb-4">
                            <i class="fas fa-chart-line me-2"></i><?php echo SITE_NAME; ?>
                        </h4>
                        <hr>
                        
                        <nav class="nav flex-column">
                            <div class="nav-item mb-3">
                                <h6 class="text-muted text-uppercase small">CADASTRO</h6>
                            </div>
                            <a class="nav-link active" href="gerenciar_ted_recebidos.php">
                                <i class="fas fa-download me-2"></i>TED RECEBIDOS
                            </a>
                            <a class="nav-link" href="gerenciar_ted_concedidos.php">
                                <i class="fas fa-upload me-2"></i>TED CONCEDIDOS
                            </a>
                            
                            <hr class="my-3">
                            
                            <a class="nav-link" href="principal.php">
                                <i class="fas fa-home me-2"></i>Dashboard
                            </a>
                            <a class="nav-link" href="index.php" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>Ver Site Público
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-0">
                <div class="main-content">
                    <!-- Top Navbar -->
                    <nav class="navbar navbar-expand-lg navbar-custom">
                        <div class="container-fluid">
                            <div class="navbar-nav ms-auto">
                                <div class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle me-2"></i>
                                        <?php echo htmlspecialchars($_SESSION['usuario_nome'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="perfil.php">
                                            <i class="fas fa-user me-2"></i>Meu Perfil
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="logout.php">
                                            <i class="fas fa-sign-out-alt me-2"></i>Sair
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>

                    <!-- Dashboard Content -->
                    <div class="p-4">
                        <div class="row mb-4">
                            <div class="col-12">
                                <h2><i class="fas fa-download me-2"></i>Gerenciar TED RECEBIDOS</h2>
                                <p class="text-muted">Cadastre e gerencie os TEDs recebidos pelo sistema</p>
                            </div>
                        </div>

                        <?php if ($sucesso): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $sucesso; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($erro): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $erro; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Formulário de Cadastro -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-plus-circle me-2"></i>Cadastrar Novo TED Recebido
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="numero_ted" class="form-label">Número TED *</label>
                                            <input type="text" class="form-control" id="numero_ted" name="numero_ted" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="data_recebimento" class="form-label">Data Recebimento *</label>
                                            <input type="date" class="form-control" id="data_recebimento" name="data_recebimento" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="valor" class="form-label">Valor *</label>
                                            <input type="text" class="form-control" id="valor" name="valor" placeholder="0,00" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="remetente" class="form-label">Remetente *</label>
                                            <input type="text" class="form-control" id="remetente" name="remetente" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-select" id="status" name="status">
                                                <option value="pendente">Pendente</option>
                                                <option value="processado">Processado</option>
                                                <option value="rejeitado">Rejeitado</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="descricao" class="form-label">Descrição</label>
                                            <textarea class="form-control" id="descricao" name="descricao" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary" id="btn_salvar_ted" name="btn_salvar">
                                        <i class="fas fa-save me-2"></i>Cadastrar TED
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Lista de TEDs -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-list me-2"></i>Lista de TEDs Recebidos
                                </h5>
                            </div>
                            <div class="card-body">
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
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($teds)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-4">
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
                                                        <td class="actions-column">
                                                            <!-- Botões para desktop -->
                                                            <div class="actions-buttons">
                                                                <button class="btn btn-sm btn-outline-info" title="Visualizar" onclick="visualizarTed(<?php echo $ted['id']; ?>)">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-primary" title="Editar">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-warning" title="Prestação de Contas" onclick="abrirRCO(<?php echo $ted['id']; ?>, 'recebidos')" id="btnRCO_<?php echo $ted['id']; ?>">
                                                                    <i class="fas fa-file-invoice"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-danger" title="Excluir">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </div>
                                                            
                                                            <!-- Dropdown para mobile -->
                                                            <div class="actions-dropdown">
                                                                <div class="dropdown">
                                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fas fa-ellipsis-v"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li><a class="dropdown-item" href="#" onclick="visualizarTed(<?php echo $ted['id']; ?>)">
                                                                            <i class="fas fa-eye me-2"></i>Visualizar
                                                                        </a></li>
                                                                        <li><a class="dropdown-item" href="#">
                                                                            <i class="fas fa-edit me-2"></i>Editar
                                                                        </a></li>
                                                                        <li><a class="dropdown-item" href="#" onclick="abrirRCO(<?php echo $ted['id']; ?>, 'recebidos')">
                                                                            <i class="fas fa-file-invoice me-2"></i>Prestação de Contas
                                                                        </a></li>
                                                                        <li><hr class="dropdown-divider"></li>
                                                                        <li><a class="dropdown-item text-danger" href="#">
                                                                            <i class="fas fa-trash me-2"></i>Excluir
                                                                        </a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script>
        // Função global para abrir RCO
        function abrirRCO(tedId, tipo) {
            console.log('Abrindo RCO para TED ID:', tedId, 'Tipo:', tipo);
            const url = `rco_formulario.php?ted_id=${tedId}&tipo=${tipo}`;
            console.log('URL:', url);
            window.open(url, '_blank');
        }
        
        $(document).ready(function() {
            // Toggle menu mobile
            $('#menuToggle').on('click', function() {
                $('.sidebar').toggleClass('show');
            });
            
            // Fechar menu ao clicar fora
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.sidebar, #menuToggle').length) {
                    $('.sidebar').removeClass('show');
                }
            });
            
            $('#tabelaTeds').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                },
                pageLength: 10,
                order: [[1, 'desc']],
                responsive: true,
                columnDefs: [
                    { 
                        orderable: false, 
                        targets: [6],
                        className: "text-center"
                    },
                    {
                        targets: [0, 1, 2, 3, 4, 5],
                        className: "text-center"
                    }
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm'
                    }
                ]
            });

            // Máscara para valor monetário
            $('#valor').on('input', function() {
                let value = this.value.replace(/\D/g, '');
                value = (value/100).toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                this.value = value;
            });
        });
        
        function visualizarTed(id) {
            // Buscar dados do TED via AJAX
            $.ajax({
                url: 'ajax_buscar_ted.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        mostrarModalVisualizacao(response.data);
                    } else {
                        alert('Erro ao carregar dados do TED: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao carregar dados do TED');
                }
            });
        }
        
        function mostrarModalVisualizacao(ted) {
            const modal = $(`
                <div class="modal fade" id="modalVisualizarTed" tabindex="-1" aria-labelledby="modalVisualizarTedLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalVisualizarTedLabel">
                                    <i class="fas fa-eye me-2"></i>Detalhes do TED - ${ted.numero_termo || 'N/A'}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6><i class="fas fa-info-circle me-2"></i>Informações Básicas</h6>
                                        <table class="table table-sm">
                                            <tr><td><strong>Número TED:</strong></td><td>${ted.numero_termo || 'N/A'}</td></tr>
                                            <tr><td><strong>Número SIAFI:</strong></td><td>${ted.numero_siafi || 'N/A'}</td></tr>
                                            <tr><td><strong>Concedente:</strong></td><td>${ted.concedente || 'N/A'}</td></tr>
                                            <tr><td><strong>Situação:</strong></td><td>${ted.situacao_documento || 'N/A'}</td></tr>
                                            <tr><td><strong>Plataforma:</strong></td><td>${ted.plataforma || 'N/A'}</td></tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h6><i class="fas fa-cogs me-2"></i>Dados Operacionais</h6>
                                        <table class="table table-sm">
                                            <tr><td><strong>Coordenação:</strong></td><td>${ted.coordenacao || 'N/A'}</td></tr>
                                            <tr><td><strong>Tipo Aplicação:</strong></td><td>${ted.tipo_aplicacao || 'N/A'}</td></tr>
                                            <tr><td><strong>Executante:</strong></td><td>${ted.executante_ifms || 'N/A'}</td></tr>
                                            <tr><td><strong>Processo SUAP:</strong></td><td>${ted.processo_suap || 'N/A'}</td></tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <h6><i class="fas fa-calendar-alt me-2"></i>Vigência e Valores</h6>
                                        <table class="table table-sm">
                                            <tr><td><strong>Vigência Inicial:</strong></td><td>${ted.vigencia_inicial || 'N/A'}</td></tr>
                                            <tr><td><strong>Vigência Final:</strong></td><td>${ted.vigencia_final || 'N/A'}</td></tr>
                                            <tr><td><strong>Valor Firmado:</strong></td><td>${ted.valor_firmado ? 'R$ ' + parseFloat(ted.valor_firmado).toLocaleString('pt-BR', {minimumFractionDigits: 2}) : 'N/A'}</td></tr>
                                            <tr><td><strong>Valor Executado:</strong></td><td>${ted.valor_executado ? 'R$ ' + parseFloat(ted.valor_executado).toLocaleString('pt-BR', {minimumFractionDigits: 2}) : 'N/A'}</td></tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <h6><i class="fas fa-file-alt me-2"></i>Objeto da Despesa</h6>
                                        <p>${ted.titulo_objeto_despesa || 'N/A'}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Fechar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `);
            
            $('body').append(modal);
            $('#modalVisualizarTed').modal('show');
            
            // Remover modal quando fechado
            $('#modalVisualizarTed').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }
        
        function verificarStatusRCO(tedId, tipo) {
            $.ajax({
                url: 'ajax_buscar_rco.php',
                type: 'GET',
                data: { ted_id: tedId, tipo: tipo },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        const status = response.data.status;
                        const $btn = $(`#btnRCO_${tedId}`);
                        
                        // Atualizar cor e ícone do botão baseado no status
                        $btn.removeClass('btn-outline-warning btn-outline-info btn-outline-success btn-outline-primary');
                        
                        switch(status) {
                            case 'preenchimento':
                                $btn.addClass('btn-outline-warning').attr('title', 'RCO em preenchimento');
                                break;
                            case 'finalizado':
                                $btn.addClass('btn-outline-info').attr('title', 'RCO finalizado - Aguardando assinatura');
                                break;
                            case 'assinado':
                                $btn.addClass('btn-outline-primary').attr('title', 'RCO assinado - Aguardando envio');
                                break;
                            case 'enviado':
                                $btn.addClass('btn-outline-success').attr('title', 'RCO enviado para PROAD');
                                break;
                        }
                    }
                },
                error: function() {
                    console.log('Erro ao verificar status do RCO');
                }
            });
        }
        
        // Verificar status dos RCOs ao carregar a página
        $(document).ready(function() {
            <?php foreach ($teds as $ted): ?>
                verificarStatusRCO(<?php echo $ted['id']; ?>, 'recebidos');
            <?php endforeach; ?>
        });
    </script>
</body>
</html>
