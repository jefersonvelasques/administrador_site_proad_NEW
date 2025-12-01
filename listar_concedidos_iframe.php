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
    <title>TED CONCEDIDOS</title>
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
        .data-vencida {
            background-color: #f8d7da !important;
            color: #721c24 !important;
            font-weight: bold;
        }
        .data-valida {
            background-color: #d1edff !important;
            color: #0c5460 !important;
        }
        .valor-formatado {
            font-weight: bold;
            color: #28a745;
        }
        .btn-sm {
            font-size: 12px !important;
            margin: 1px !important;
        }
        
        /* Garantir que os botões não quebrem linha */
        td:last-child {
            white-space: nowrap !important;
            width: 120px !important;
        }
        
        /* Ajustar largura da tabela */
        .table {
            width: 100% !important;
            table-layout: fixed !important;
            margin-bottom: 0 !important;
        }
        
        /* Garantir que o container da tabela ocupe toda a largura */
        .table-responsive {
            width: 100% !important;
            overflow-x: auto !important;
            max-width: 100% !important;
        }
        
        /* Remover scroll horizontal desnecessário */
        .dataTables_wrapper {
            overflow-x: hidden !important;
            width: 100% !important;
        }
        
        /* Ajustar largura do container principal */
        .container-fluid {
            max-width: 100% !important;
            padding: 0 15px !important;
        }
        
        /* Ajustar largura das colunas para melhor responsividade */
        #tabela-teds th,
        #tabela-teds td {
            word-wrap: break-word !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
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
        
        /* Estilos para paginação */
        .dataTables_paginate {
            margin-top: 15px !important;
        }
        
        .dataTables_info {
            margin-top: 15px !important;
            color: #6c757d !important;
            font-size: 14px !important;
        }
        
        /* Sistema de Notificações Toast */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        
        .toast {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            border: none;
            margin-bottom: 15px;
            min-width: 350px;
            max-width: 450px;
            animation: slideInRight 0.3s ease-out;
        }
        
        .toast.success {
            border-left: 4px solid #28a745;
        }
        
        .toast.error {
            border-left: 4px solid #dc3545;
        }
        
        .toast.warning {
            border-left: 4px solid #ffc107;
        }
        
        .toast.info {
            border-left: 4px solid #17a2b8;
        }
        
        .toast-header {
            background: transparent;
            border-bottom: 1px solid #f8f9fa;
            padding: 15px 20px 10px;
        }
        
        .toast-body {
            padding: 10px 20px 20px;
            font-size: 14px;
            color: #495057;
        }
        
        .toast-icon {
            width: 24px;
            height: 24px;
            margin-right: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }
        
        .toast-icon.success {
            background: #28a745;
        }
        
        .toast-icon.error {
            background: #dc3545;
        }
        
        .toast-icon.warning {
            background: #ffc107;
            color: #212529;
        }
        
        .toast-icon.info {
            background: #17a2b8;
        }
        
        .toast-title {
            font-weight: 600;
            color: #212529;
            margin: 0;
        }
        
        .toast-message {
            margin: 5px 0 0 0;
            line-height: 1.4;
        }
        
        .toast-close {
            background: none;
            border: none;
            font-size: 18px;
            color: #6c757d;
            cursor: pointer;
            padding: 0;
            margin-left: auto;
        }
        
        .toast-close:hover {
            color: #495057;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        .toast.fade-out {
            animation: slideOutRight 0.3s ease-in forwards;
        }
        .footer-sisproad {
            background-color: #000000;
            color: #ffffff;
            text-align: center;
            padding: 15px 0;
            margin-top: 30px;
            font-size: 14px;
        }
        #tabela-teds {
            width: 100% !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
            font-size: 14px !important;
            border-collapse: collapse !important;
        }
        #tabela-teds th {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
            color: white !important;
            padding: 15px 8px !important;
            border: 1px solid #dee2e6 !important;
            font-weight: 600 !important;
            text-align: center !important;
        }
        #tabela-teds td {
            padding: 10px 8px !important;
            border: 1px solid #dee2e6 !important;
            vertical-align: middle !important;
        }
        #tabela-teds tbody tr:hover {
            background-color: #f8f9fa !important;
        }
        .text-right {
            text-align: right !important;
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
    <?php if (isset($erro)): ?>
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $erro; ?>
        </div>
    <?php else: ?>

    <div class="container-fluid" style="width: 100%; max-width: 100%; padding: 0;">
        <!-- Cabeçalho com título e botão voltar -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="fas fa-upload me-2"></i>TED CONCEDIDOS</h4>
        <button class="btn btn-secondary btn-sm" onclick="voltarDashboard()">
            <i class="fas fa-arrow-left me-2"></i>Voltar ao Dashboard
        </button>
    </div>

    <!-- Botões de Ação -->
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="d-flex gap-2">
                    <a href="javascript:void(0)" class="btn btn-primary" onclick="carregarPaginaIframe('cadastrar_concedidos.php')">
                        <i class="fas fa-plus"></i> Cadastrar TED
                    </a>
                <a href="javascript:void(0)" class="btn btn-success" onclick="exportarExcel()">
                    <i class="fas fa-file-excel"></i> Exportar Excel
                </a>
                <a href="javascript:void(0)" class="btn btn-danger" onclick="exportarPdf()">
                    <i class="fas fa-file-pdf"></i> Exportar PDF
                </a>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table id="tabela-teds" class="table table-striped table-hover">
            <thead class="thead-dark">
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
                    echo "<td class='text-right valor-formatado'>" . $valor_firmado_formatado . "</td>";
                    echo "<td class='text-right valor-formatado'>" . $valor_executado_formatado . "</td>";
                    echo "<td>";
                    echo "<button class='btn btn-info btn-sm' onclick='mostrar($id)' title='Visualizar detalhes'><i class='fa fa-eye'></i></button> ";
                    echo "<button class='btn btn-warning btn-sm' onclick='editar($id)' title='Editar TED'><i class='fa fa-edit'></i></button> ";
                    echo "<button class='btn btn-danger btn-sm' onclick='excluir($id)' title='Excluir TED'><i class='fa fa-trash'></i></button>";
                    
                    // Botão de prestação de contas - só aparece se vigência final for menor que hoje
                    if ($vigencia_final_formatada && $vigencia_final_formatada !== '') {
                        try {
                            $dataVigencia = DateTime::createFromFormat('d/m/Y', $vigencia_final_formatada);
                            if ($dataVigencia) {
                                $hoje = new DateTime();
                                if ($dataVigencia < $hoje) {
                                    echo " <button class='btn btn-success btn-sm' onclick='prestacaoContas($id)' title='Prestação de Contas'><i class='fa fa-file-invoice'></i></button>";
                                }
                            }
                        } catch (Exception $e) {
                            // Se houver erro, não mostrar o botão
                        }
                    }
                    
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='9' class='text-center'>Nenhum registro encontrado</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

    </div> <!-- Fechar container-fluid -->
    
    <!-- Rodapé SISPROAD -->
    <div class="footer-sisproad">
        <div class="container">
            <p class="mb-0">SISPROAD - 2025 - Desenvolvido pela DIRCC</p>
        </div>
    </div>
    
    <!-- Container para notificações toast -->
    <div class="toast-container" id="toast-container"></div>
    
    <?php endif; ?>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            console.log('Inicializando DataTable...');
            
            // Verificar mensagens da URL
            checkUrlMessages();
            
            // Verificar se a tabela existe
            if ($('#tabela-teds').length === 0) {
                console.error('Tabela #tabela-teds não encontrada!');
                return;
            }
            
            // Verificar se jQuery DataTable está carregado
            if (typeof $.fn.DataTable === 'undefined') {
                console.error('DataTable não está carregado!');
                return;
            }
            
            // Aguardar um pouco para garantir que o DOM esteja totalmente carregado
            setTimeout(function() {
                inicializarDataTable();
            }, 100);
        });
        
        function inicializarDataTable() {
            try {
                // Verificar se a tabela tem o número correto de colunas
                var headerCols = $('#tabela-teds thead th').length;
                var bodyRows = $('#tabela-teds tbody tr').length;
                var bodyCols = 0;
                
                if (bodyRows > 0) {
                    bodyCols = $('#tabela-teds tbody tr:first td').length;
                }
                
                console.log('Colunas no cabeçalho:', headerCols);
                console.log('Linhas no corpo:', bodyRows);
                console.log('Colunas no corpo:', bodyCols);
                
                // Se não há dados, criar uma linha vazia com o número correto de colunas
                if (bodyRows === 0) {
                    var emptyRow = '<tr>';
                    for (var i = 0; i < headerCols; i++) {
                        emptyRow += '<td></td>';
                    }
                    emptyRow += '</tr>';
                    $('#tabela-teds tbody').html(emptyRow);
                    bodyCols = headerCols;
                }
                
                if (headerCols !== bodyCols) {
                    console.error('Incompatibilidade no número de colunas! Cabeçalho:', headerCols, 'Corpo:', bodyCols);
                    return;
                }
                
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
                    
                    // Notificar o iframe pai para ajustar altura
                    setTimeout(function() {
                        if (window.parent && window.parent.ajustarAlturaIframe) {
                            window.parent.ajustarAlturaIframe();
                        }
                    }, 500);
                }
            });
            
            } catch (error) {
                console.error('Erro ao inicializar DataTable:', error);
                // Fallback: mostrar tabela sem DataTable
                $('#tabela-teds').addClass('table table-striped table-hover');
            }
        }
        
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
                
                // Notificar o iframe pai para ajustar altura
                setTimeout(function() {
                    if (window.parent && window.parent.ajustarAlturaIframe) {
                        window.parent.ajustarAlturaIframe();
                    }
                }, 200);
            }
        });
        
        function voltarDashboard() {
            // Voltar para o dashboard principal
            parent.location.reload();
        }
        
        function carregarPaginaIframe(pagina) {
            // Carregar página dentro do iframe
            parent.carregarPaginaIframe(pagina);
        }
        
        // Sistema de notificações toast
        function showToast(type, title, message, duration = 5000) {
            const container = document.getElementById('toast-container');
            const toastId = 'toast-' + Date.now();
            
            const icons = {
                success: '✓',
                error: '✕',
                warning: '⚠',
                info: 'ℹ'
            };
            
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.id = toastId;
            
            toast.innerHTML = `
                <div class="toast-header">
                    <div class="d-flex align-items-center">
                        <div class="toast-icon ${type}">${icons[type]}</div>
                        <h6 class="toast-title">${title}</h6>
                    </div>
                    <button type="button" class="toast-close" onclick="closeToast('${toastId}')">&times;</button>
                </div>
                <div class="toast-body">
                    <p class="toast-message">${message}</p>
                </div>
            `;
            
            container.appendChild(toast);
            
            // Auto-remover após o tempo especificado
            setTimeout(() => {
                closeToast(toastId);
            }, duration);
        }
        
        function closeToast(toastId) {
            const toast = document.getElementById(toastId);
            if (toast) {
                toast.classList.add('fade-out');
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }
        }
        
        // Verificar se há mensagens de sucesso na URL
        function checkUrlMessages() {
            const urlParams = new URLSearchParams(window.location.search);
            const success = urlParams.get('success');
            const error = urlParams.get('error');
            
            if (success) {
                showToast('success', 'Sucesso!', decodeURIComponent(success), 6000);
                // Limpar URL
                window.history.replaceState({}, document.title, window.location.pathname);
            }
            
            if (error) {
                showToast('error', 'Erro!', decodeURIComponent(error), 8000);
                // Limpar URL
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        }
        
        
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
                        showToast('error', 'Erro!', 'Erro ao carregar dados do TED: ' + response.message, 6000);
                    }
                },
                error: function() {
                    showToast('error', 'Erro de Conexão!', 'Erro ao carregar dados do TED.', 6000);
                }
            });
        }
        
        function editar(id) {
            // Carregar página de edição dentro do iframe
            parent.carregarPaginaIframe('editar_concedidos.php?id=' + id);
        }
        
        function excluir(id) {
            if (confirm('Tem certeza que deseja excluir este TED? Esta ação não pode ser desfeita.')) {
                $.ajax({
                    url: 'ajax_excluir_ted_concedido.php',
                    type: 'POST',
                    data: { id: id },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showToast('success', 'TED Excluído!', 'O TED foi excluído com sucesso da base de dados.', 5000);
                            // Recarregar a página para atualizar a lista
                            setTimeout(() => {
                                location.reload();
                            }, 2000);
                        } else {
                            showToast('error', 'Erro ao Excluir!', 'Erro ao excluir TED: ' + response.message, 8000);
                        }
                    },
                    error: function() {
                        showToast('error', 'Erro de Conexão!', 'Erro ao excluir TED. Verifique sua conexão.', 6000);
                    }
                });
            }
        }
        
        // Funções de exportação
        function exportarExcel() {
            const searchValue = $('.dataTables_filter input').val();
            let url = 'exportar_excel_concedidos.php';
            if (searchValue) {
                url += '?search=' + encodeURIComponent(searchValue);
            }
            window.open(url, '_blank');
        }
        
        function exportarPdf() {
            const searchValue = $('.dataTables_filter input').val();
            let url = 'exportar_pdf_concedidos.php';
            if (searchValue) {
                url += '?search=' + encodeURIComponent(searchValue);
            }
            window.open(url, '_blank');
        }
        
        function prestacaoContas(id) {
            // Implementar funcionalidade de prestação de contas
            showToast('info', 'Prestação de Contas', 'Funcionalidade de prestação de contas será implementada em breve.', 5000);
        }
        
        function mostrarModalDetalhes(dados) {
            // Criar modal dinamicamente
            const modalHtml = `
                <div class="modal fade" id="modalDetalhes" tabindex="-1">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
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
                                                <p><strong>Nº TED:</strong> <span class="badge bg-primary">${dados.numero_termo}</span></p>
                                                <p><strong>Nº SIAFI:</strong> ${dados.numero_siafi}</p>
                                                <p><strong>Título/Objeto:</strong> ${dados.titulo_objeto}</p>
                                                <p><strong>Situação:</strong> <span class="badge bg-info">${dados.situacao}</span></p>
                                                <p><strong>Coordenação:</strong> ${dados.coordenacao}</p>
                                                <p><strong>Tipo de Aplicação:</strong> ${dados.tipo_aplicacao}</p>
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
                                <button type="button" class="btn btn-warning" onclick="editar(${dados.id})">
                                    <i class="fas fa-edit me-2"></i>Editar TED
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
</body>
</html>
