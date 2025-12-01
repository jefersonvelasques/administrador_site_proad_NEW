<?php
require_once 'config.php';
verificarPermissao('cadastrar', 'ted_concedidos');

// Habilitar logs de debug temporariamente
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log de debug
error_log("=== DEBUG CADASTRO TED CONCEDIDO ===");
error_log("POST data: " . print_r($_POST, true));
error_log("FILES data: " . print_r($_FILES, true));

try {
    $pdo = conectarDB();
    
    // Receber dados do formulário (apenas campos que existem no formulário)
    $numero_termo = $_POST['numero_termo'] ?? '';
    $numero_siafi = $_POST['numero_siafi'] ?? '';
    $titulo_objeto = $_POST['titulo_objeto_despesa'] ?? '';
    $situacao = $_POST['situacao_documento'] ?? 'Pendente';
    $vigencia_inicial = $_POST['vigencia_inicial'] ?? null;
    $vigencia_final = $_POST['vigencia_final'] ?? null;
    $valor_firmado = $_POST['valor_firmado'] ?? 0;
    $valor_executado = $_POST['valor_executado'] ?? 0;
    $proponente = $_POST['proponente'] ?? '';
    $coordenacao = $_POST['coordenacao'] ?? '';
    $tipo_aplicacao = $_POST['tipo_aplicacao'] ?? '';
    $executante_ifms = $_POST['executante_ifms'] ?? '';
    $plataforma = $_POST['plataforma'] ?? '';
    $processo_suap = $_POST['processo_suap'] ?? '';
    $link_processo_suap = $_POST['link_processo_suap'] ?? '';
    $data_rco = $_POST['data_rco'] ?? null;
    $link_drive_rco = $_POST['link_drive_rco'] ?? '';
    
    // Debug específico para executante_ifms
    error_log("executante_ifms recebido: " . var_export($executante_ifms, true));
    error_log("executante_ifms vazio? " . (empty($executante_ifms) ? 'SIM' : 'NÃO'));
    
    // Campos removidos - não existem na base de dados
    
    // Validação de campos obrigatórios (apenas campos que existem no formulário)
    $campos_obrigatorios = [
        'numero_termo' => $numero_termo,
        'proponente' => $proponente,
        'titulo_objeto_despesa' => $titulo_objeto,
        'situacao_documento' => $situacao,
        'executante_ifms' => $executante_ifms,
        'vigencia_inicial' => $vigencia_inicial,
        'vigencia_final' => $vigencia_final,
        'valor_firmado' => $valor_firmado
    ];
    
    $campos_vazios = [];
    foreach ($campos_obrigatorios as $campo => $valor) {
        if (empty($valor) || trim($valor) === '') {
            $campos_vazios[] = $campo;
        }
    }
    
    if (!empty($campos_vazios)) {
        error_log("Campos vazios encontrados: " . implode(', ', $campos_vazios));
        echo "Erro: Preencha todos os campos obrigatórios que estão em vermelho";
        exit;
    }
    
    // Converter datas do formato brasileiro para americano
    if ($vigencia_inicial) {
        $vigencia_inicial = DateTime::createFromFormat('d/m/Y', $vigencia_inicial);
        $vigencia_inicial = $vigencia_inicial ? $vigencia_inicial->format('Y-m-d') : null;
    }
    
    if ($vigencia_final) {
        $vigencia_final = DateTime::createFromFormat('d/m/Y', $vigencia_final);
        $vigencia_final = $vigencia_final ? $vigencia_final->format('Y-m-d') : null;
    }
    
    if ($data_rco) {
        $data_rco = DateTime::createFromFormat('d/m/Y', $data_rco);
        $data_rco = $data_rco ? $data_rco->format('Y-m-d') : null;
    }
    
    // Converter valores para decimal
    $valor_firmado = str_replace(['R$', '.', ','], ['', '', '.'], $valor_firmado);
    $valor_firmado = floatval($valor_firmado);
    
    $valor_executado = str_replace(['R$', '.', ','], ['', '', '.'], $valor_executado);
    $valor_executado = floatval($valor_executado);
    
    // Processar upload de arquivos
    $plano_trabalho_aprovado = '';
    $termo_aprovado = '';
    
    $anexos_dir = 'anexos_teds_concedidos';
    if (!is_dir($anexos_dir)) {
        mkdir($anexos_dir, 0755, true);
    }
    
    // Upload do plano de trabalho
    if (isset($_FILES['plano_trabalho_aprovado']) && $_FILES['plano_trabalho_aprovado']['error'] == 0) {
        $extensao = pathinfo($_FILES['plano_trabalho_aprovado']['name'], PATHINFO_EXTENSION);
        $nome_arquivo = 'plano_' . time() . '_' . rand(1000, 9999) . '.' . $extensao;
        $caminho_arquivo = $anexos_dir . '/' . $nome_arquivo;
        
        if (move_uploaded_file($_FILES['plano_trabalho_aprovado']['tmp_name'], $caminho_arquivo)) {
            $plano_trabalho_aprovado = $nome_arquivo;
        }
    }
    
    // Upload do termo aprovado
    if (isset($_FILES['termo_aprovado']) && $_FILES['termo_aprovado']['error'] == 0) {
        $extensao = pathinfo($_FILES['termo_aprovado']['name'], PATHINFO_EXTENSION);
        $nome_arquivo = 'termo_' . time() . '_' . rand(1000, 9999) . '.' . $extensao;
        $caminho_arquivo = $anexos_dir . '/' . $nome_arquivo;
        
        if (move_uploaded_file($_FILES['termo_aprovado']['tmp_name'], $caminho_arquivo)) {
            $termo_aprovado = $nome_arquivo;
        }
    }
    
    // Inserir no banco de dados (apenas campos que existem na tabela)
    $sql = "INSERT INTO teds_concedidos (
        numero_termo, numero_siafi, proponente, titulo_objeto_despesa, situacao_documento, 
        coordenacao, tipo_aplicacao, executante_ifms, plataforma, vigencia_inicial, vigencia_final, valor_firmado, 
        valor_executado, processo_suap, link_processo_suap, data_rco, link_drive_rco, 
        plano_trabalho_aprovado, termo_aprovado
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Debug dos valores antes do INSERT
    $valores_insert = [
        $numero_termo, $numero_siafi, $proponente, $titulo_objeto, $situacao, 
        $coordenacao, $tipo_aplicacao, $executante_ifms, $plataforma, $vigencia_inicial, $vigencia_final, $valor_firmado, 
        $valor_executado, $processo_suap, $link_processo_suap, $data_rco, $link_drive_rco, 
        $plano_trabalho_aprovado, $termo_aprovado
    ];
    
    error_log("Valores para INSERT: " . print_r($valores_insert, true));
    error_log("executante_ifms no INSERT: " . var_export($executante_ifms, true));
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute($valores_insert);
    
    if ($result) {
        echo "sucesso";
    } else {
        echo "erro";
    }
    
} catch (Exception $e) {
    echo "erro: " . $e->getMessage();
}
?>
