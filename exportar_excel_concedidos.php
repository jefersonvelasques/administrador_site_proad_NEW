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
        $whereClause = "WHERE (numero_termo LIKE ? OR proponente LIKE ? OR titulo_objeto_despesa LIKE ? OR situacao_documento LIKE ?)";
        $searchParam = "%$search%";
        $params = [$searchParam, $searchParam, $searchParam, $searchParam];
    }
    
    $query = $pdo->prepare("SELECT * FROM teds_concedidos $whereClause ORDER BY id DESC");
    $query->execute($params);
    $teds = $query->fetchAll(PDO::FETCH_ASSOC);
    
    // Limpar qualquer output anterior
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Configurar headers para download
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="teds_concedidos_' . date('Y-m-d_H-i-s') . '.xls"');
    header('Cache-Control: max-age=0');
    header('Pragma: public');
    
    // Iniciar output buffer
    ob_start();
    
    // Adicionar BOM para UTF-8
    echo "\xEF\xBB\xBF";
    
    // Iniciar tabela HTML para Excel
    echo "<table border='1'>\n";
    echo "<tr><th colspan='9' style='background-color: #4CAF50; color: white; text-align: center; font-weight: bold;'>TEDs Concedidos - Relatório</th></tr>\n";
    echo "<tr><th colspan='9' style='text-align: center;'>Gerado em: " . date('d/m/Y H:i:s') . "</th></tr>\n";
    echo "<tr><th colspan='9' style='height: 10px;'></th></tr>\n";
    
    // Cabeçalho da tabela
    echo "<tr style='background-color: #f2f2f2; font-weight: bold;'>\n";
    echo "<th>Nº TED</th>\n";
    echo "<th>Proponente</th>\n";
    echo "<th>Título/Objeto</th>\n";
    echo "<th>Situação</th>\n";
    echo "<th>Vigência Inicial</th>\n";
    echo "<th>Vigência Final</th>\n";
    echo "<th>Valor Firmado</th>\n";
    echo "<th>Valor Executado</th>\n";
    echo "<th>Data Criação</th>\n";
    echo "</tr>\n";
    
    // Dados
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
        
        $data_criacao = '';
        if ($ted['created_at']) {
            $date = DateTime::createFromFormat('Y-m-d H:i:s', $ted['created_at']);
            $data_criacao = $date ? $date->format('d/m/Y H:i') : $ted['created_at'];
        }
        
        // Formatar valores
        $valor_firmado = 'R$ ' . number_format((float)$ted['valor_firmado'], 2, ',', '.');
        $valor_executado = 'R$ ' . number_format((float)$ted['valor_executado'], 2, ',', '.');
        
        // Limpar e escapar dados para Excel mantendo acentuação
        $numero_termo = $ted['numero_termo'];
        $proponente = $ted['proponente'];
        $titulo = str_replace(["\r\n", "\n", "\r", "\t"], " ", $ted['titulo_objeto_despesa']);
        $situacao = $ted['situacao_documento'];
        
        echo "<tr>\n";
        echo "<td>" . $numero_termo . "</td>\n";
        echo "<td>" . $proponente . "</td>\n";
        echo "<td>" . $titulo . "</td>\n";
        echo "<td>" . $situacao . "</td>\n";
        echo "<td>" . $vigencia_inicial . "</td>\n";
        echo "<td>" . $vigencia_final . "</td>\n";
        echo "<td>" . $valor_firmado . "</td>\n";
        echo "<td>" . $valor_executado . "</td>\n";
        echo "<td>" . $data_criacao . "</td>\n";
        echo "</tr>\n";
    }
    
    // Fechar tabela HTML
    echo "</table>\n";
    
    // Enviar conteúdo
    ob_end_flush();
    
} catch (Exception $e) {
    echo "Erro ao gerar Excel: " . $e->getMessage();
}
?>

