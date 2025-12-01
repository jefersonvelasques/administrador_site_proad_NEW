<?php
require_once 'config.php';
verificarPermissao('editar', 'ted_concedidos');

// Configurar para não exibir erros
error_reporting(0);
ini_set('display_errors', 0);

try {
    $pdo = conectarDB();
    
    $id = intval($_POST['id'] ?? 0);
    
    if ($id <= 0) {
        echo "erro: ID inválido";
        exit;
    }
    
    // Receber dados do formulário (apenas campos que existem na tabela)
    $numero_termo = $_POST['numero_termo'] ?? '';
    $numero_siafi = $_POST['numero_siafi'] ?? '';
    $proponente = $_POST['proponente'] ?? '';
    $titulo_objeto = $_POST['titulo_objeto'] ?? '';
    $situacao = $_POST['situacao'] ?? 'Pendente';
    $coordenacao = $_POST['coordenacao'] ?? '';
    $tipo_aplicacao = $_POST['tipo_aplicacao'] ?? '';
    $executante_ifms = $_POST['executante_ifms'] ?? '';
    $plataforma = $_POST['plataforma'] ?? '';
    $vigencia_inicial = $_POST['vigencia_inicial'] ?? null;
    $vigencia_final = $_POST['vigencia_final'] ?? null;
    $valor_firmado = $_POST['valor_firmado'] ?? 0;
    $valor_executado = $_POST['valor_executado'] ?? 0;
    $processo_suap = $_POST['processo_suap'] ?? '';
    $link_processo_suap = $_POST['link_processo_suap'] ?? '';
    $data_rco = $_POST['data_rco'] ?? null;
    $link_drive_rco = $_POST['link_drive_rco'] ?? '';
    
    // Validação de campos obrigatórios
    $campos_obrigatorios = [
        'numero_termo' => $numero_termo,
        'proponente' => $proponente,
        'titulo_objeto' => $titulo_objeto,
        'situacao' => $situacao,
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
    
    // Buscar dados atuais para verificar arquivos existentes
    $stmt = $pdo->prepare("SELECT plano_trabalho_aprovado, termo_aprovado FROM teds_concedidos WHERE id = ?");
    $stmt->execute([$id]);
    $dados_atuais = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $plano_trabalho_aprovado = $dados_atuais['plano_trabalho_aprovado'];
    $termo_aprovado = $dados_atuais['termo_aprovado'];
    
    // Processar upload de arquivos
    $anexos_dir = 'anexos_teds_concedidos';
    if (!is_dir($anexos_dir)) {
        mkdir($anexos_dir, 0755, true);
    }
    
    // Upload do plano de trabalho
    if (isset($_FILES['plano_trabalho_aprovado']) && $_FILES['plano_trabalho_aprovado']['error'] == 0) {
        // Remover arquivo antigo se existir
        if ($plano_trabalho_aprovado && file_exists($anexos_dir . '/' . $plano_trabalho_aprovado)) {
            unlink($anexos_dir . '/' . $plano_trabalho_aprovado);
        }
        
        $extensao = pathinfo($_FILES['plano_trabalho_aprovado']['name'], PATHINFO_EXTENSION);
        $nome_arquivo = 'plano_' . time() . '_' . rand(1000, 9999) . '.' . $extensao;
        $caminho_arquivo = $anexos_dir . '/' . $nome_arquivo;
        
        if (move_uploaded_file($_FILES['plano_trabalho_aprovado']['tmp_name'], $caminho_arquivo)) {
            $plano_trabalho_aprovado = $nome_arquivo;
        }
    }
    
    // Upload do termo aprovado
    if (isset($_FILES['termo_aprovado']) && $_FILES['termo_aprovado']['error'] == 0) {
        // Remover arquivo antigo se existir
        if ($termo_aprovado && file_exists($anexos_dir . '/' . $termo_aprovado)) {
            unlink($anexos_dir . '/' . $termo_aprovado);
        }
        
        $extensao = pathinfo($_FILES['termo_aprovado']['name'], PATHINFO_EXTENSION);
        $nome_arquivo = 'termo_' . time() . '_' . rand(1000, 9999) . '.' . $extensao;
        $caminho_arquivo = $anexos_dir . '/' . $nome_arquivo;
        
        if (move_uploaded_file($_FILES['termo_aprovado']['tmp_name'], $caminho_arquivo)) {
            $termo_aprovado = $nome_arquivo;
        }
    }
    
    // Atualizar no banco de dados (incluindo todos os campos)
    $sql = "UPDATE teds_concedidos SET 
        numero_termo = ?, numero_siafi = ?, proponente = ?, titulo_objeto_despesa = ?, situacao_documento = ?,
        coordenacao = ?, tipo_aplicacao = ?, executante_ifms = ?, plataforma = ?, vigencia_inicial = ?, vigencia_final = ?, 
        valor_firmado = ?, valor_executado = ?, processo_suap = ?, link_processo_suap = ?, data_rco = ?, link_drive_rco = ?,
        plano_trabalho_aprovado = ?, termo_aprovado = ?, updated_at = CURRENT_TIMESTAMP
        WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        $numero_termo, $numero_siafi, $proponente, $titulo_objeto, $situacao, $coordenacao, $tipo_aplicacao,
        $executante_ifms, $plataforma, $vigencia_inicial, $vigencia_final, $valor_firmado, $valor_executado, 
        $processo_suap, $link_processo_suap, $data_rco, $link_drive_rco, $plano_trabalho_aprovado, $termo_aprovado, $id
    ]);
    
    if ($result) {
        echo "sucesso";
    } else {
        echo "erro";
    }
    
} catch (Exception $e) {
    echo "erro: " . $e->getMessage();
}

?>
