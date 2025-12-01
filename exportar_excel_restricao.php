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
    
    // Configurar headers para download
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="restricoes_' . date('Y-m-d_H-i-s') . '.xls"');
    header('Cache-Control: max-age=0');
    header('Pragma: public');
    
    // Iniciar output buffer
    ob_start();
    
    // Adicionar BOM para UTF-8
    echo "\xEF\xBB\xBF";
    
    // Iniciar tabela HTML para Excel
    echo "<table border='1'>\n";
    echo "<tr><th colspan='8' style='background-color: #4CAF50; color: white; text-align: center; font-weight: bold;'>Restrições - Relatório</th></tr>\n";
    echo "<tr><th colspan='8' style='text-align: center;'>Gerado em: " . date('d/m/Y H:i:s') . "</th></tr>\n";
    echo "<tr><th colspan='8' style='height: 10px;'></th></tr>\n";
    
    // Cabeçalho da tabela
    echo "<tr style='background-color: #f2f2f2; font-weight: bold;'>\n";
    echo "<th>ID</th>\n";
    echo "<th>Documento SIAFI</th>\n";
    echo "<th>Código Restrição</th>\n";
    echo "<th>Detalhamento</th>\n";
    echo "<th>Data Restrição</th>\n";
    echo "<th>Pendente</th>\n";
    echo "<th>Data Registro</th>\n";
    echo "<th>Data Resolução</th>\n";
    echo "</tr>\n";
    
    // Dados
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
        
        // Limpar dados
        $documento_siafi = htmlspecialchars($restricao['documento_SIAFI'], ENT_QUOTES, 'UTF-8');
        $codigo_restricao = htmlspecialchars($codigo_completo, ENT_QUOTES, 'UTF-8');
        $detalhamento = htmlspecialchars($restricao['detalhamento'], ENT_QUOTES, 'UTF-8');
        $pendente = htmlspecialchars($restricao['pendente'], ENT_QUOTES, 'UTF-8');
        
        echo "<tr>\n";
        echo "<td>" . $restricao['id'] . "</td>\n";
        echo "<td>" . $documento_siafi . "</td>\n";
        echo "<td>" . $codigo_restricao . "</td>\n";
        echo "<td>" . $detalhamento . "</td>\n";
        echo "<td>" . $data_restricao . "</td>\n";
        echo "<td>" . $pendente . "</td>\n";
        echo "<td>" . $data_registro . "</td>\n";
        echo "<td>" . $data_resolucao . "</td>\n";
        echo "</tr>\n";
    }
    
    echo "</table>\n";
    
    // Enviar output
    ob_end_flush();
    
} catch (Exception $e) {
    echo "Erro ao gerar Excel: " . $e->getMessage();
}
?>

