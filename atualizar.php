<?php
require_once 'config.php';
verificarPermissao('editar', 'ted_recebidos');

// Verificar se é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Método não permitido';
    exit;
}

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo 'ID inválido';
    exit;
}

try {
    $pdo = conectarDB();
    
    // Verificar se TED existe
    $stmt = $pdo->prepare("SELECT * FROM teds WHERE id = ?");
    $stmt->execute([$id]);
    $ted_atual = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ted_atual) {
        echo 'TED não encontrado';
        exit;
    }
    
    // Preparar dados
    $numero_termo = trim($_POST['numero_termo'] ?? '');
    $numero_siafi = trim($_POST['numero_siafi'] ?? '');
    $concedente = trim($_POST['concedente'] ?? '');
    $titulo_objeto_despesa = trim($_POST['titulo_objeto_despesa'] ?? '');
    $situacao_documento = trim($_POST['situacao_documento'] ?? '');
    $coordenacao = trim($_POST['coordenacao'] ?? '');
    $tipo_aplicacao = trim($_POST['tipo_aplicacao'] ?? '');
    $executante_ifms = trim($_POST['executante_ifms'] ?? '');
    $plataforma = trim($_POST['plataforma'] ?? '');
    $vigencia_inicial = $_POST['vigencia_inicial'] ?? '';
    $vigencia_final = $_POST['vigencia_final'] ?? '';
    $valor_firmado = $_POST['valor_firmado'] ?? '0';
    $valor_executado = $_POST['valor_executado'] ?? '0';
    $processo_suap = trim($_POST['processo_suap'] ?? '');
    $link_processo_suap = trim($_POST['link_processo_suap'] ?? '');
    $fiscal_ted = trim($_POST['fiscal_ted'] ?? '');
    $fiscal_ted_suplente = trim($_POST['fiscal_ted_suplente'] ?? '');
    $portaria_fiscal = trim($_POST['portaria_fiscal'] ?? '');
    $data_rco = $_POST['data_rco'] ?? '';
    $link_drive_rco = trim($_POST['link_drive_rco'] ?? '');
    
    // Validar campos obrigatórios
    if (empty($numero_termo) || empty($concedente) || empty($titulo_objeto_despesa) || 
        empty($situacao_documento) || empty($executante_ifms) || empty($vigencia_inicial) || 
        empty($vigencia_final) || empty($valor_firmado)) {
        echo 'Erro: Preencha todos os campos obrigatórios';
        exit;
    }
    
    // Converter datas do formato brasileiro para o formato do banco
    $vigencia_inicial = DateTime::createFromFormat('d/m/Y', $vigencia_inicial);
    if (!$vigencia_inicial) {
        echo 'Erro: Data de vigência inicial inválida';
        exit;
    }
    $vigencia_inicial = $vigencia_inicial->format('Y-m-d');
    
    $vigencia_final = DateTime::createFromFormat('d/m/Y', $vigencia_final);
    if (!$vigencia_final) {
        echo 'Erro: Data de vigência final inválida';
        exit;
    }
    $vigencia_final = $vigencia_final->format('Y-m-d');
    
    // Converter data RCO se informada
    $data_rco_formatted = null;
    if (!empty($data_rco)) {
        $data_rco_obj = DateTime::createFromFormat('d/m/Y', $data_rco);
        if ($data_rco_obj) {
            $data_rco_formatted = $data_rco_obj->format('Y-m-d');
        }
    }
    
    // Converter valores monetários
    $valor_firmado = str_replace(['R$', '.', ','], ['', '', '.'], $valor_firmado);
    $valor_firmado = floatval($valor_firmado);
    
    $valor_executado = str_replace(['R$', '.', ','], ['', '', '.'], $valor_executado);
    $valor_executado = floatval($valor_executado);
    
    // Processar upload de arquivos
    $plano_trabalho_aprovado = $ted_atual['plano_trabalho_aprovado'];
    $termo_aprovado = $ted_atual['termo_aprovado'];
    
    // Criar diretório de anexos se não existir
    $anexos_dir = 'anexos_teds_recebidos';
    if (!is_dir($anexos_dir)) {
        mkdir($anexos_dir, 0755, true);
    }
    
    // Upload do plano de trabalho
    if (isset($_FILES['plano_trabalho_aprovado']) && $_FILES['plano_trabalho_aprovado']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['plano_trabalho_aprovado'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if ($file_extension === 'pdf') {
            // Excluir arquivo anterior se existir
            if ($plano_trabalho_aprovado && file_exists($anexos_dir . '/' . $plano_trabalho_aprovado)) {
                unlink($anexos_dir . '/' . $plano_trabalho_aprovado);
            }
            
            $filename = 'plano_' . $numero_termo . '_' . time() . '.pdf';
            $filepath = $anexos_dir . '/' . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $plano_trabalho_aprovado = $filename;
            }
        }
    }
    
    // Upload do termo aprovado
    if (isset($_FILES['termo_aprovado']) && $_FILES['termo_aprovado']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['termo_aprovado'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if ($file_extension === 'pdf') {
            // Excluir arquivo anterior se existir
            if ($termo_aprovado && file_exists($anexos_dir . '/' . $termo_aprovado)) {
                unlink($anexos_dir . '/' . $termo_aprovado);
            }
            
            $filename = 'termo_' . $numero_termo . '_' . time() . '.pdf';
            $filepath = $anexos_dir . '/' . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $termo_aprovado = $filename;
            }
        }
    }
    
    // Atualizar no banco de dados
    $sql = "UPDATE teds SET 
        numero_termo = ?, numero_siafi = ?, concedente = ?, titulo_objeto_despesa = ?, 
        situacao_documento = ?, coordenacao = ?, tipo_aplicacao = ?, executante_ifms = ?, 
        plataforma = ?, vigencia_inicial = ?, vigencia_final = ?, valor_firmado = ?, valor_executado = ?, 
        processo_suap = ?, link_processo_suap = ?, fiscal_ted = ?, fiscal_ted_suplente = ?, 
        portaria_fiscal = ?, data_rco = ?, link_drive_rco = ?, plano_trabalho_aprovado = ?, 
        termo_aprovado = ?, data_atualizacao = NOW()
        WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        $numero_termo, $numero_siafi, $concedente, $titulo_objeto_despesa, $situacao_documento,
        $coordenacao, $tipo_aplicacao, $executante_ifms, $plataforma, $vigencia_inicial, $vigencia_final,
        $valor_firmado, $valor_executado, $processo_suap, $link_processo_suap, $fiscal_ted,
        $fiscal_ted_suplente, $portaria_fiscal, $data_rco_formatted, $link_drive_rco, 
        $plano_trabalho_aprovado, $termo_aprovado, $id
    ]);
    
    if ($result) {
        echo 'sucesso';
    } else {
        echo 'Erro ao atualizar TED';
    }
    
} catch (Exception $e) {
    echo 'Erro: ' . $e->getMessage();
}
?>
