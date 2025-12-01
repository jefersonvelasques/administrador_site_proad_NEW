<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';

try {
    $pdo = conectarDB();
    $tabela = 'teds_concedidos';
    $query = $pdo->query("SELECT * FROM $tabela ORDER BY id DESC");
    $res = $query->fetchAll(PDO::FETCH_ASSOC);
    $linhas = @count($res);
} catch (Exception $e) {
    $res = [];
    $linhas = 0;
    $erro = "Erro ao conectar com o banco de dados: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta TEDs Concedidos - <?php echo SITE_NAME; ?></title>
    
    <!-- CSS necessário para o DataTable -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header-section {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        .header-section h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .header-section p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .btn-voltar {
            background: linear-gradient(45deg, #6c757d, #495057);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-voltar:hover {
            transform: translateY(-2px);
            color: white;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #343a40, #495057);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }
        .card-header h4 {
            margin: 0;
            font-weight: 600;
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
    <!-- Header Section -->
    <div class="header-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-upload me-3"></i>Consulta TEDs Concedidos</h1>
                    <p class="mb-0">Visualize informações sobre os Termos de Execução Descentralizada concedidos</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php" class="btn btn-voltar">
                        <i class="fas fa-arrow-left me-2"></i>Voltar ao Início
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $erro; ?>
                    </div>
                <?php else: ?>

        <!-- Card com a tabela -->
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-table me-2"></i>Lista de TEDs Concedidos</h4>
            </div>
            <div class="card-body p-0">
                    <div class="table-responsive">
                    <table id="tabela-teds" class="table table-striped table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                <th>Nº TED</th>
                                <th>Proponente</th>
                                <th>Título/Objeto</th>
                                <th>Situação</th>
                                <th>Vigência Inicial</th>
                                <th>Vigência Final</th>
                                <th>Valor Firmado</th>
                                <th>Valor Executado</th>
                                <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            if ($linhas > 0) {
                                for ($i = 0; $i < $linhas; $i++) {
                                    $id = $res[$i]['id'];
                                    $numero_termo = $res[$i]['numero_termo'];  
                                    $proponente = $res[$i]['proponente'];
                                    $titulo_objeto = $res[$i]['titulo_objeto_despesa'];
                                    $situacao = $res[$i]['situacao_documento'];
                                    $vigencia_inicial = $res[$i]['vigencia_inicial'];
                                    $vigencia_final = $res[$i]['vigencia_final'];
                                    $valor_firmado = $res[$i]['valor_firmado'];
                                    $valor_executado = $res[$i]['valor_executado'];
                                    
                                    // Formatar datas
                                    $vigencia_inicial_formatada = $vigencia_inicial ? date('d/m/Y', strtotime($vigencia_inicial)) : '';
                                    $vigencia_final_formatada = $vigencia_final ? date('d/m/Y', strtotime($vigencia_final)) : '';
                                    
                                    // Formatar valores
                                    $valor_firmado_formatado = $valor_firmado ? 'R$ ' . number_format($valor_firmado, 2, ',', '.') : 'R$ 0,00';
                                    $valor_executado_formatado = $valor_executado ? 'R$ ' . number_format($valor_executado, 2, ',', '.') : 'R$ 0,00';
                                    
                                    // Verificar status da vigência
                                    $vigenciaClass = '';
                                    if ($vigencia_final != '' && $vigencia_final != '0000-00-00') {
                                        try {
                                            // Converter data brasileira para formato do DateTime
                                            $dataVigencia = DateTime::createFromFormat('d/m/Y', $vigencia_final);
                                            if ($dataVigencia) {
                                                $hoje = new DateTime();
                                                if ($dataVigencia < $hoje) {
                                                    $vigenciaClass = 'data-vencida';
                                                } else {
                                                    $vigenciaClass = 'data-valida';
                                                }
                                            }
                                        } catch (Exception $e) {
                                            // Se houver erro, não aplicar classe
                                            $vigenciaClass = '';
                                        }
                                    }
                                    
                                    // Classe da situação
                                    $classe_situacao = '';
                                    switch($situacao) {
                                        case 'Pendente':
                                            $classe_situacao = 'status-pendente';
                                            break;
                                        case 'Processado':
                                            $classe_situacao = 'status-processado';
                                            break;
                                        case 'Rejeitado':
                                            $classe_situacao = 'status-rejeitado';
                                            break;
                                    }
                                    
                                    echo "<tr>";
                                    echo "<td class='text-center'>" . htmlspecialchars($numero_termo, ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td>" . htmlspecialchars($proponente, ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td>" . htmlspecialchars($titulo_objeto, ENT_QUOTES, 'UTF-8') . "</td>";
                                    echo "<td class='text-center'><span class='status-badge $classe_situacao'>" . htmlspecialchars($situacao, ENT_QUOTES, 'UTF-8') . "</span></td>";
                                    echo "<td class='text-center'>" . $vigencia_inicial_formatada . "</td>";
                                    echo "<td class='text-center'>" . $vigencia_final_formatada . "</td>";
                                    echo "<td class='text-end'><strong>" . $valor_firmado_formatado . "</strong></td>";
                                    echo "<td class='text-end'><strong>" . $valor_executado_formatado . "</strong></td>";
                                    echo "<td class='text-center'>";
                                    echo "<button class='btn btn-info btn-sm' onclick='mostrar($id)' title='Visualizar detalhes'>";
                                    echo "<i class='fas fa-eye'></i>";
                                    echo "</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='9' class='text-center py-5'>";
                                echo "<div class='d-flex flex-column align-items-center'>";
                                echo "<i class='fas fa-database fa-3x text-muted mb-3'></i>";
                                echo "<h5 class='text-muted mb-2'>Nenhum TED Concedido cadastrado</h5>";
                                echo "<p class='text-muted mb-3'>A tabela teds_concedidos está vazia no momento.</p>";
                                echo "<div class='alert alert-info d-inline-block mb-0'>";
                                echo "<i class='fas fa-info-circle me-2'></i>";
                                echo "<strong>Para adicionar dados:</strong> Acesse o sistema administrativo e cadastre TEDs concedidos.";
                                echo "</div>";
                                echo "</div>";
                                echo "</td></tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>

        <style>
        /* Estilos específicos para o DataTable de consulta pública */
        #tabela-teds {
            width: 100% !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
            font-size: 14px !important;
        }

        #tabela-teds th {
            background-color: #343a40 !important;
            color: white !important;
            font-weight: 600 !important;
            font-size: 13px !important;
            padding: 15px 12px !important;
            text-align: center !important;
            border: none !important;
        }

        #tabela-teds td {
            padding: 12px !important;
            font-size: 14px !important;
            border: 1px solid #dee2e6 !important;
            vertical-align: middle !important;
        }

        #tabela-teds tbody tr:hover {
            background-color: #f8f9fa !important;
        }

        /* Larguras específicas das colunas */
        #tabela-teds th:nth-child(1),
        #tabela-teds td:nth-child(1) {
            width: 8% !important; /* Nº TED */
        }

        #tabela-teds th:nth-child(2),
        #tabela-teds td:nth-child(2) {
            width: 15% !important; /* Proponente */
        }

        #tabela-teds th:nth-child(3),
        #tabela-teds td:nth-child(3) {
            width: 22% !important; /* Título/Objeto */
        }

        #tabela-teds th:nth-child(4),
        #tabela-teds td:nth-child(4) {
            width: 12% !important; /* Situação */
        }

        #tabela-teds th:nth-child(5),
        #tabela-teds td:nth-child(5) {
            width: 9% !important; /* Vigência Inicial */
        }

        #tabela-teds th:nth-child(6),
        #tabela-teds td:nth-child(6) {
            width: 9% !important; /* Vigência Final */
        }

        #tabela-teds th:nth-child(7),
        #tabela-teds td:nth-child(7) {
            width: 9% !important; /* Valor Firmado */
        }

        #tabela-teds th:nth-child(8),
        #tabela-teds td:nth-child(8) {
            width: 9% !important; /* Valor Executado */
        }

        #tabela-teds th:nth-child(9),
        #tabela-teds td:nth-child(9) {
            width: 7% !important; /* Ações */
            text-align: center !important;
        }

        /* Destacar datas vencidas */
        .data-vencida {
            color: #dc3545 !important;
            font-weight: bold !important;
            background-color: rgba(220, 53, 69, 0.1) !important;
        }

        /* Destacar datas válidas */
        .data-valida {
            color: #28a745 !important;
            font-weight: bold !important;
            background-color: rgba(40, 167, 69, 0.1) !important;
        }

        /* Badge de situação */
        .badge {
            font-size: 0.75rem !important;
            padding: 0.5em 0.75em !important;
        }
        
        /* Status badges */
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

        /* Botão de ação */
        #tabela-teds .btn {
            padding: 6px 10px !important;
            font-size: 12px !important;
            margin: 2px !important;
            border-radius: 4px !important;
            transition: all 0.3s ease !important;
        }

        #tabela-teds .btn:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2) !important;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            #tabela-teds {
                font-size: 12px !important;
            }
            
            #tabela-teds th,
            #tabela-teds td {
                padding: 8px 6px !important;
            }
        }

        /* Ajustes para iframe - garantir que a tabela não seja cortada */
        .table-responsive {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }

        #tabela-teds {
            min-width: 1200px !important; /* Largura mínima para evitar corte */
        }

        /* Garantir que o container tenha largura adequada */
        .container {
            max-width: 100% !important;
            padding-left: 15px !important;
            padding-right: 15px !important;
        }

        /* Ajustar largura do card para não ser cortado */
        .card {
            overflow-x: auto !important;
        }

        /* Melhorar layout do DataTable */
        .dataTables_wrapper {
            margin-top: 20px;
            width: 100% !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 15px;
        }

        /* Ajustar largura do campo de pesquisa */
        .dataTables_filter {
            float: right !important;
            margin-bottom: 15px !important;
        }

        .dataTables_filter input[type="search"] {
            width: 250px !important;
            padding: 8px 12px !important;
            font-size: 14px !important;
            border: 1px solid #ced4da !important;
            border-radius: 6px !important;
            margin-left: 10px !important;
        }

        .dataTables_filter input[type="search"]:focus {
            outline: none !important;
            border-color: #28a745 !important;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
        }

        .dataTables_filter label {
            font-weight: 500 !important;
            color: #495057 !important;
            margin-bottom: 0 !important;
        }

        /* Estilos para paginação */
        .dataTables_paginate {
            text-align: center !important;
            margin-top: 20px !important;
        }

        .dataTables_paginate .paginate_button {
            padding: 8px 12px !important;
            margin: 0 2px !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 4px !important;
            background: white !important;
            color: #495057 !important;
            text-decoration: none !important;
            transition: all 0.3s ease !important;
        }

        .dataTables_paginate .paginate_button:hover {
            background: #28a745 !important;
            color: white !important;
            border-color: #28a745 !important;
        }

        .dataTables_paginate .paginate_button.current {
            background: #28a745 !important;
            color: white !important;
            border-color: #28a745 !important;
        }

        .dataTables_paginate .paginate_button.disabled {
            background: #f8f9fa !important;
            color: #6c757d !important;
            border-color: #dee2e6 !important;
            cursor: not-allowed !important;
        }

        /* Estilos para seletor de registros por página */
        .dataTables_length {
            margin-bottom: 20px !important;
        }

        .dataTables_length select {
            padding: 6px 10px !important;
            border: 1px solid #ced4da !important;
            border-radius: 4px !important;
            font-size: 14px !important;
            margin: 0 5px !important;
        }

        .dataTables_length select:focus {
            outline: none !important;
            border-color: #28a745 !important;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
        }

        .dataTables_length label {
            font-weight: 500 !important;
            color: #495057 !important;
            margin-bottom: 0 !important;
        }

        /* Estilos para informações da tabela */
        .dataTables_info {
            color: #6c757d !important;
            font-size: 14px !important;
            margin-top: 20px !important;
        }
        </style>

        <!-- Scripts necessários para o DataTable -->
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            console.log('Inicializando DataTable...');
            console.log('Tabela encontrada:', $('#tabela-teds').length);
            
            // Aguardar um pouco para garantir que o DOM esteja pronto
            setTimeout(function() {
                try {
                    // Inicializar DataTable igual ao administrativo
                    $('#tabela-teds').DataTable({
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                        },
                        pageLength: 15,
                        order: [[0, 'desc']],
                        responsive: true,
                        autoWidth: false,
                        scrollX: false,
                        columnDefs: [
                            { width: "10%", targets: 0 }, // Nº TED
                            { width: "18%", targets: 1 }, // Proponente
                            { width: "22%", targets: 2 }, // Título/Objeto
                            { width: "12%", targets: 3 }, // Situação
                            { width: "10%", targets: 4 }, // Vigência Inicial
                            { width: "10%", targets: 5 }, // Vigência Final
                            { width: "9%", targets: 6 }, // Valor Firmado
                            { width: "9%", targets: 7 }, // Valor Executado
                            { width: "10%", targets: 8, orderable: false }   // Ações
                        ],
                        dom: 'lfrtip',
                        search: {
                            smart: true,
                            regex: false,
                            caseInsensitive: true
                        },
                        drawCallback: function() {
                            // Aplicar classes de data após o redesenho da tabela
                            $('#tabela-teds tbody tr').each(function() {
                                var $row = $(this);
                                var vigenciaFinal = $row.find('td:eq(5)').text(); // Coluna 5 = Vigência Final
                                if (vigenciaFinal && vigenciaFinal !== '') {
                                    try {
                                        var dataVigencia = new Date(vigenciaFinal.split('/').reverse().join('-'));
                                        var hoje = new Date();
                                        if (dataVigencia < hoje) {
                                            $row.find('td:eq(5)').addClass('data-vencida');
                                        } else {
                                            $row.find('td:eq(5)').addClass('data-valida');
                                        }
                                    } catch (e) {
                                        // Ignorar erros de parsing de data
                                    }
                                }
                            });
                        },
                        initComplete: function() {
                            console.log('DataTable inicializado com sucesso!');
                            
                            // Adicionar placeholder ao campo de pesquisa
                            $('.dataTables_filter input').attr('placeholder', 'Pesquisar TEDs...');
                            
                            // Ajustar colunas após inicialização (verificar se responsive está disponível)
                            try {
                                this.api().columns.adjust();
                                if (this.api().responsive && typeof this.api().responsive.recalc === 'function') {
                                    this.api().responsive.recalc();
                                }
                            } catch (e) {
                                console.log('Responsive recalc não disponível:', e);
                            }
                        }
                    });
                } catch (error) {
                    console.error('Erro ao inicializar DataTable:', error);
                }
            }, 100);
        });
        
        // Redimensionar tabela quando a janela for redimensionada
        $(window).on('resize', function() {
            if ($.fn.DataTable.isDataTable('#tabela-teds')) {
                try {
                    $('#tabela-teds').DataTable().columns.adjust();
                    var table = $('#tabela-teds').DataTable();
                    if (table.responsive && typeof table.responsive.recalc === 'function') {
                        table.responsive.recalc();
                    }
                } catch (e) {
                    console.log('Erro ao redimensionar DataTable:', e);
                }
            }
        });

        function mostrar(id) {
            // Buscar dados do TED via AJAX
            $.ajax({
                url: 'ajax_mostrar_ted_concedido.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        mostrarModalDetalhes(response.data);
                    } else {
                        alert('Erro ao carregar dados: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao carregar dados do TED');
                }
            });
        }

        function mostrarModalDetalhes(dados) {
            // Criar modal dinamicamente
            const modalHtml = `
                <div class="modal fade" id="modalDetalhes" tabindex="-1">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title"><i class="fas fa-file-contract me-2"></i>Detalhes do TED Concedido</h5>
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
                                                <p><strong>Nº TED:</strong> <span class="badge bg-success">${dados.numero_termo}</span></p>
                                                <p><strong>Nº SIAFI:</strong> ${dados.numero_siafi}</p>
                                                <p><strong>Título/Objeto:</strong> ${dados.titulo_objeto}</p>
                                                <p><strong>Situação:</strong> <span class="badge bg-info">${dados.situacao}</span></p>
                                                <p><strong>Coordenação:</strong> ${dados.coordenacao}</p>
                                                <p><strong>Tipo de Aplicação:</strong> ${dados.tipo_aplicacao}</p>
                                                <p><strong>Executante/Proponente:</strong> ${dados.executante_ifms}</p>
                                                <p><strong>Plataforma:</strong> ${dados.plataforma}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Proponente e Valores -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-building me-2"></i>Proponente e Valores</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>Proponente:</strong> ${dados.proponente}</p>
                                                <hr>
                                                <p><strong>Valor Firmado:</strong> <span class="text-success fw-bold">${dados.valor_firmado}</span></p>
                                                <p><strong>Valor Executado:</strong> <span class="text-info fw-bold">${dados.valor_executado}</span></p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Vigências -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Vigências</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>Vigência Inicial:</strong> ${dados.vigencia_inicial}</p>
                                                <p><strong>Vigência Final:</strong> ${dados.vigencia_final}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Processo SUAP -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-link me-2"></i>Processo SUAP</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>Processo SUAP:</strong> ${dados.processo_suap}</p>
                                                <p><strong>Link Processo:</strong> 
                                                    ${dados.link_processo_suap !== 'Não informado' ? 
                                                        `<a href="${dados.link_processo_suap}" target="_blank" class="btn btn-sm btn-outline-primary">Abrir Link</a>` : 
                                                        dados.link_processo_suap
                                                    }
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- RCO -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-file-alt me-2"></i>RCO</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>Data RCO:</strong> ${dados.data_rco}</p>
                                                <p><strong>Link Drive RCO:</strong> 
                                                    ${dados.link_drive_rco !== 'Não informado' ? 
                                                        `<a href="${dados.link_drive_rco}" target="_blank" class="btn btn-sm btn-outline-primary">Abrir Link</a>` : 
                                                        dados.link_drive_rco
                                                    }
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Anexos -->
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-paperclip me-2"></i>Anexos</h6>
                                            </div>
                                            <div class="card-body">
                                                <p><strong>Plano de Trabalho:</strong> 
                                                    ${dados.plano_trabalho_aprovado !== 'Não informado' ? 
                                                        `<a href="anexos_teds_concedidos/${dados.plano_trabalho_aprovado}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-file-pdf me-1"></i>Visualizar PDF
                                                        </a>` : 
                                                        dados.plano_trabalho_aprovado
                                                    }
                                                </p>
                                                <p><strong>Termo Aprovado:</strong> 
                                                    ${dados.termo_aprovado !== 'Não informado' ? 
                                                        `<a href="anexos_teds_concedidos/${dados.termo_aprovado}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-file-pdf me-1"></i>Visualizar PDF
                                                        </a>` : 
                                                        dados.termo_aprovado
                                                    }
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Informações do Sistema -->
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0"><i class="fas fa-cog me-2"></i>Informações do Sistema</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><strong>Data de Criação:</strong> ${dados.created_at}</p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Última Atualização:</strong> ${dados.updated_at}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
            `;
            
            // Remover modal existente
            $('#modalDetalhes').remove();
            
            // Adicionar novo modal
            $('body').append(modalHtml);
            
            // Mostrar modal
            const modal = new bootstrap.Modal(document.getElementById('modalDetalhes'));
            modal.show();
        }
    </script>

        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>SISPROAD - 2025 - Desenvolvido pela DIRCC</p>
        </div>
    </footer>
</body>
</html>