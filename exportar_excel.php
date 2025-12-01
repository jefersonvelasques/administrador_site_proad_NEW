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
    
    // Configurar headers para download
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="teds_' . date('Y-m-d_H-i-s') . '.xls"');
    header('Cache-Control: max-age=0');
    header('Pragma: public');
    
    // Iniciar output buffer
    ob_start();
    
    // Adicionar BOM para UTF-8
    echo "\xEF\xBB\xBF";
    
    // Iniciar tabela HTML para Excel
    echo "<table border='1'>\n";
    echo "<tr><th colspan='18' style='background-color: #4CAF50; color: white; text-align: center; font-weight: bold;'>TEDs - Relatório</th></tr>\n";
    echo "<tr><th colspan='18' style='text-align: center;'>Gerado em: " . date('d/m/Y H:i:s') . "</th></tr>\n";
    echo "<tr><th colspan='18' style='height: 10px;'></th></tr>\n";
    
    // Cabeçalho da tabela
    echo "<tr style='background-color: #f2f2f2; font-weight: bold;'>\n";
    echo "<th>Nº TED</th>\n";
    echo "<th>Nº SIAFI</th>\n";
    echo "<th>Concedente</th>\n";
    echo "<th>Título/Objeto</th>\n";
    echo "<th>Situação</th>\n";
    echo "<th>Coordenação</th>\n";
    echo "<th>Tipo Aplicação</th>\n";
    echo "<th>Executante</th>\n";
    echo "<th>Vigência Inicial</th>\n";
    echo "<th>Vigência Final</th>\n";
    echo "<th>Valor Firmado</th>\n";
    echo "<th>Valor Executado</th>\n";
    echo "<th>Processo SUAP</th>\n";
    echo "<th>Fiscal TED</th>\n";
    echo "<th>Fiscal Suplente</th>\n";
    echo "<th>Portaria Fiscal</th>\n";
    echo "<th>Data RCO</th>\n";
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
        
        $data_rco = '';
        if ($ted['data_rco'] && $ted['data_rco'] != '0000-00-00') {
            $date = DateTime::createFromFormat('Y-m-d', $ted['data_rco']);
            $data_rco = $date ? $date->format('d/m/Y') : $ted['data_rco'];
        }
        
        $data_criacao = '';
        if ($ted['data_criacao']) {
            $date = DateTime::createFromFormat('Y-m-d H:i:s', $ted['data_criacao']);
            $data_criacao = $date ? $date->format('d/m/Y H:i') : $ted['data_criacao'];
        }
        
        // Formatar valores
        $valor_firmado = 'R$ ' . number_format((float)$ted['valor_firmado'], 2, ',', '.');
        $valor_executado = 'R$ ' . number_format((float)$ted['valor_executado'], 2, ',', '.');
        
        // Limpar e escapar dados para Excel mantendo acentuação
        $numero_termo = $ted['numero_termo'];
        $numero_siafi = $ted['numero_siafi'] ?? '';
        $concedente = $ted['concedente'];
        $titulo = str_replace(["\r\n", "\n", "\r", "\t"], " ", $ted['titulo_objeto_despesa']);
        $situacao = $ted['situacao_documento'];
        $coordenacao = $ted['coordenacao'] ?? '';
        $tipo_aplicacao = $ted['tipo_aplicacao'] ?? '';
        $executante = $ted['executante_ifms'];
        $processo_suap = $ted['processo_suap'] ?? '';
        $fiscal_ted = $ted['fiscal_ted'] ?? '';
        $fiscal_suplente = $ted['fiscal_ted_suplente'] ?? '';
        $portaria = $ted['portaria_fiscal'] ?? '';
        
        echo "<tr>\n";
        echo "<td>" . $numero_termo . "</td>\n";
        echo "<td>" . $numero_siafi . "</td>\n";
        echo "<td>" . $concedente . "</td>\n";
        echo "<td>" . $titulo . "</td>\n";
        echo "<td>" . $situacao . "</td>\n";
        echo "<td>" . $coordenacao . "</td>\n";
        echo "<td>" . $tipo_aplicacao . "</td>\n";
        echo "<td>" . $executante . "</td>\n";
        echo "<td>" . $vigencia_inicial . "</td>\n";
        echo "<td>" . $vigencia_final . "</td>\n";
        echo "<td>" . $valor_firmado . "</td>\n";
        echo "<td>" . $valor_executado . "</td>\n";
        echo "<td>" . $processo_suap . "</td>\n";
        echo "<td>" . $fiscal_ted . "</td>\n";
        echo "<td>" . $fiscal_suplente . "</td>\n";
        echo "<td>" . $portaria . "</td>\n";
        echo "<td>" . $data_rco . "</td>\n";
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
