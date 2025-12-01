<?php
// Suprimir avisos e notices
error_reporting(0);
ini_set('display_errors', 0);

require_once 'config.php';
verificarLogin();

try {
    $pdo = conectarDB();
    
    // Verificar se há filtros
    $whereClause = "";
    $params = [];
    
    $searchValue = $_GET['search'] ?? '';
    $filtroPendente = $_GET['filtro_pendente'] ?? '';
    
    if (!empty($searchValue)) {
        $whereClause = "WHERE (r.documento_SIAFI LIKE ? OR r.detalhamento LIKE ? OR crg.titulo LIKE ?)";
        $searchParam = "%$searchValue%";
        $params = [$searchParam, $searchParam, $searchParam];
    } else {
        $whereClause = "WHERE 1=1";
    }
    
    if (!empty($filtroPendente) && ($filtroPendente === 'SIM' || $filtroPendente === 'NÃO')) {
        $whereClause .= " AND r.pendente = ?";
        $params[] = $filtroPendente;
    }
    
    $query = $pdo->prepare("SELECT r.*, crg.titulo as titulo_codigo FROM restricao r LEFT JOIN codigo_restricao_gestao crg ON r.codigo_restricao = crg.codigo $whereClause ORDER BY r.id DESC");
    $query->execute($params);
    $restricoes = $query->fetchAll(PDO::FETCH_ASSOC);
    
    // Limpar qualquer output anterior
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // HTML para PDF com melhor formatação
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Restrições - Relatório</title>
        <style>
            @page { margin: 1cm; }
            body { 
                font-family: Arial, sans-serif; 
                font-size: 10px; 
                margin: 0; 
                padding: 0;
                color: #333;
            }
            .header { 
                text-align: center; 
                margin-bottom: 20px; 
                border-bottom: 2px solid #333;
                padding-bottom: 10px;
            }
            .header h1 { 
                color: #333; 
                margin: 0; 
                font-size: 18px;
            }
            .header p { 
                color: #666; 
                margin: 5px 0; 
                font-size: 12px;
            }
            table { 
                width: 100%; 
                border-collapse: collapse; 
                margin-top: 10px; 
                font-size: 8px;
                table-layout: fixed;
            }
            th, td { 
                border: 1px solid #333; 
                padding: 4px; 
                text-align: left; 
                vertical-align: top;
                word-wrap: break-word;
                overflow-wrap: break-word;
            }
            th { 
                background-color: #f2f2f2; 
                font-weight: bold; 
                font-size: 8px;
            }
            .col-id { width: 5%; }
            .col-documento { width: 12%; }
            .col-codigo { width: 15%; }
            .col-detalhamento { width: 30%; }
            .col-data { width: 10%; }
            .col-pendente { width: 8%; }
            .data { text-align: center; }
            .pendente { text-align: center; }
            .pendente-sim { background-color: #ffebee; }
            .pendente-nao { background-color: #e8f5e9; }
            .footer { 
                margin-top: 20px; 
                text-align: center; 
                font-size: 8px; 
                color: #666; 
                border-top: 1px solid #ccc;
                padding-top: 10px;
            }
            .break-page { page-break-before: always; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>Restrições - Relatório</h1>
            <p>Gerado em: ' . date('d/m/Y H:i:s') . '</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th class="col-id">ID</th>
                    <th class="col-documento">Documento SIAFI</th>
                    <th class="col-codigo">Código Restrição</th>
                    <th class="col-detalhamento">Detalhamento</th>
                    <th class="col-data">Data Restrição</th>
                    <th class="col-pendente">Pendente</th>
                    <th class="col-data">Data Registro</th>
                    <th class="col-data">Data Resolução</th>
                </tr>
            </thead>
            <tbody>';
    
    foreach ($restricoes as $restricao) {
        // Formatar datas
        $data_restricao = '';
        if ($restricao['data_restricao'] && $restricao['data_restricao'] != '0000-00-00') {
            $date = DateTime::createFromFormat('Y-m-d', $restricao['data_restricao']);
            $data_restricao = $date ? $date->format('d/m/Y') : $restricao['data_restricao'];
        }
        
        $data_registro = '';
        if ($restricao['data_registro'] && $restricao['data_registro'] != '0000-00-00') {
            $date = DateTime::createFromFormat('Y-m-d', $restricao['data_registro']);
            $data_registro = $date ? $date->format('d/m/Y') : $restricao['data_registro'];
        }
        
        $data_resolucao = '';
        if ($restricao['data_resolucao'] && $restricao['data_resolucao'] != '0000-00-00') {
            $date = DateTime::createFromFormat('Y-m-d', $restricao['data_resolucao']);
            $data_resolucao = $date ? $date->format('d/m/Y') : $restricao['data_resolucao'];
        }
        
        // Código com título
        $codigo_completo = $restricao['codigo_restricao'];
        if (!empty($restricao['titulo_codigo'])) {
            $codigo_completo .= ' - ' . $restricao['titulo_codigo'];
        }
        
        // Classe para pendente
        $pendente_class = ($restricao['pendente'] === 'SIM') ? 'pendente-sim' : 'pendente-nao';
        
        // Limpar dados para PDF
        $documento_siafi = htmlspecialchars($restricao['documento_SIAFI'], ENT_QUOTES, 'UTF-8');
        $codigo_restricao = htmlspecialchars($codigo_completo, ENT_QUOTES, 'UTF-8');
        $detalhamento = htmlspecialchars($restricao['detalhamento'], ENT_QUOTES, 'UTF-8');
        $pendente = htmlspecialchars($restricao['pendente'], ENT_QUOTES, 'UTF-8');
        
        $html .= '
                <tr>
                    <td class="col-id">' . $restricao['id'] . '</td>
                    <td class="col-documento">' . $documento_siafi . '</td>
                    <td class="col-codigo">' . $codigo_restricao . '</td>
                    <td class="col-detalhamento">' . $detalhamento . '</td>
                    <td class="col-data data">' . $data_restricao . '</td>
                    <td class="col-pendente pendente ' . $pendente_class . '">' . $pendente . '</td>
                    <td class="col-data data">' . $data_registro . '</td>
                    <td class="col-data data">' . $data_resolucao . '</td>
                </tr>';
    }
    
    $html .= '
            </tbody>
        </table>
        
        <div class="footer">
            <p>Total de Restrições: ' . count($restricoes) . '</p>
        </div>
    </body>
    </html>';
    
    // Configurar headers para HTML que pode ser convertido para PDF
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: inline; filename="restricoes_' . date('Y-m-d_H-i-s') . '.html"');
    header('Cache-Control: max-age=0');
    
    // Adicionar script para impressão automática
    $html = str_replace('</body>', '
        <script>
            window.onload = function() {
                window.print();
            }
        </script>
    </body>', $html);
    
    echo $html;
    
} catch (Exception $e) {
    echo "Erro ao gerar PDF: " . $e->getMessage();
}
?>

