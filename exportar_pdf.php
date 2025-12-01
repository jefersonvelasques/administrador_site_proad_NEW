<?php
// Suprimir avisos e notices
error_reporting(0);
ini_set('display_errors', 0);

require_once 'config.php';

try {
    $pdo = conectarDB();
    
    // Verificar se há filtros do DataTable
    $whereClause = "";
    $params = [];
    
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search = $_GET['search'];
        $whereClause = "WHERE (numero_termo LIKE ? OR concedente LIKE ? OR titulo_objeto_despesa LIKE ? OR situacao_documento LIKE ?)";
        $searchParam = "%$search%";
        $params = [$searchParam, $searchParam, $searchParam, $searchParam];
    }
    
    $query = $pdo->prepare("SELECT * FROM teds $whereClause ORDER BY id DESC");
    $query->execute($params);
    $teds = $query->fetchAll(PDO::FETCH_ASSOC);
    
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
        <title>TEDs - Relatório</title>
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
                padding: 3px; 
                text-align: left; 
                vertical-align: top;
                word-wrap: break-word;
                overflow-wrap: break-word;
            }
            th { 
                background-color: #f2f2f2; 
                font-weight: bold; 
                font-size: 7px;
            }
            .col-ted { width: 8%; }
            .col-concedente { width: 12%; }
            .col-titulo { width: 25%; }
            .col-situacao { width: 15%; }
            .col-data { width: 8%; }
            .col-valor { width: 10%; }
            .col-executante { width: 14%; }
            .valor { text-align: right; }
            .data { text-align: center; }
            .situacao { text-align: center; }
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
            <h1>TEDs - Relatório</h1>
            <p>Gerado em: ' . date('d/m/Y H:i:s') . '</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th class="col-ted">Nº TED</th>
                    <th class="col-concedente">Concedente</th>
                    <th class="col-titulo">Título/Objeto</th>
                    <th class="col-situacao">Situação</th>
                    <th class="col-data">Vig. Inicial</th>
                    <th class="col-data">Vig. Final</th>
                    <th class="col-valor">Valor Firmado</th>
                    <th class="col-valor">Valor Executado</th>
                    <th class="col-executante">Executante</th>
                </tr>
            </thead>
            <tbody>';
    
    foreach ($teds as $ted) {
        // Formatar datas com verificação de erro
        $vigencia_inicial = '';
        if ($ted['vigencia_inicial'] && $ted['vigencia_inicial'] != '0000-00-00') {
            $date = DateTime::createFromFormat('Y-m-d', $ted['vigencia_inicial']);
            $vigencia_inicial = $date ? $date->format('d/m/Y') : $ted['vigencia_inicial'];
        }
        
        $vigencia_final = '';
        if ($ted['vigencia_final'] && $ted['vigencia_final'] != '0000-00-00') {
            $date = DateTime::createFromFormat('Y-m-d', $ted['vigencia_final']);
            $vigencia_final = $date ? $date->format('d/m/Y') : $ted['vigencia_final'];
        }
        
        // Formatar valores
        $valor_firmado = 'R$ ' . number_format((float)$ted['valor_firmado'], 2, ',', '.');
        $valor_executado = 'R$ ' . number_format((float)$ted['valor_executado'], 2, ',', '.');
        
        // Manter título completo, mas quebrar linhas se necessário
        $titulo = $ted['titulo_objeto_despesa'];
        // Quebrar em linhas de no máximo 50 caracteres
        $titulo = wordwrap($titulo, 50, "\n", true);
        
        // Limpar dados para PDF
        $numero_termo = htmlspecialchars($ted['numero_termo'], ENT_QUOTES, 'UTF-8');
        $concedente = htmlspecialchars($ted['concedente'], ENT_QUOTES, 'UTF-8');
        $titulo_clean = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
        $situacao = htmlspecialchars($ted['situacao_documento'], ENT_QUOTES, 'UTF-8');
        $executante = htmlspecialchars($ted['executante_ifms'], ENT_QUOTES, 'UTF-8');
        
        $html .= '
                <tr>
                    <td class="col-ted">' . $numero_termo . '</td>
                    <td class="col-concedente">' . $concedente . '</td>
                    <td class="col-titulo">' . $titulo_clean . '</td>
                    <td class="col-situacao situacao">' . $situacao . '</td>
                    <td class="col-data data">' . $vigencia_inicial . '</td>
                    <td class="col-data data">' . $vigencia_final . '</td>
                    <td class="col-valor valor">' . $valor_firmado . '</td>
                    <td class="col-valor valor">' . $valor_executado . '</td>
                    <td class="col-executante">' . $executante . '</td>
                </tr>';
    }
    
    $html .= '
            </tbody>
        </table>
        
        <div class="footer">
            <p>Total de TEDs: ' . count($teds) . '</p>
        </div>
    </body>
    </html>';
    
    // Configurar headers para HTML que pode ser convertido para PDF
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: inline; filename="teds_' . date('Y-m-d_H-i-s') . '.html"');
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
