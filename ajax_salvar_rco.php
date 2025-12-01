<?php
require_once 'config.php';
verificarLogin();

header('Content-Type: application/json');

$ted_id = intval($_POST['ted_id'] ?? 0);
$tipo = $_POST['tipo'] ?? '';
$rco_id = intval($_POST['rco_id'] ?? 0);
$status = $_POST['status'] ?? 'preenchimento';

if ($ted_id <= 0 || empty($tipo)) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

try {
    $pdo = conectarDB();
    
    // Validar dados obrigatórios
    $required_fields = ['execucao_objeto', 'atividades_previstas', 'meta_prevista', 'atividades_executadas', 'meta_executada', 'cargo'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['success' => false, 'message' => "Campo obrigatório: {$field}"]);
            exit;
        }
    }
    
    // Preparar dados
    $data = [
        'ted_id' => $ted_id,
        'tipo' => $tipo,
        'execucao_objeto' => $_POST['execucao_objeto'],
        'atividades_previstas' => $_POST['atividades_previstas'],
        'meta_prevista' => $_POST['meta_prevista'],
        'atividades_executadas' => $_POST['atividades_executadas'],
        'meta_executada' => $_POST['meta_executada'],
        'dificuldades' => $_POST['dificuldades'] ?? '',
        'medidas' => $_POST['medidas'] ?? '',
        'comentarios' => $_POST['comentarios'] ?? '',
        'nome_executante' => $_POST['nome_executante'] ?? '',
        'cargo' => $_POST['cargo'],
        'status' => $status,
        'signature' => $_POST['signature'] ?? '',
        'data_atualizacao' => date('Y-m-d H:i:s')
    ];
    
    if ($rco_id > 0) {
        // Atualizar RCO existente
        $sql = "UPDATE rco SET 
                execucao_objeto = :execucao_objeto,
                atividades_previstas = :atividades_previstas,
                meta_prevista = :meta_prevista,
                atividades_executadas = :atividades_executadas,
                meta_executada = :meta_executada,
                dificuldades = :dificuldades,
                medidas = :medidas,
                comentarios = :comentarios,
                nome_executante = :nome_executante,
                cargo = :cargo,
                status = :status,
                signature = :signature,
                data_atualizacao = :data_atualizacao
                WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $rco_id);
        $stmt->execute($data);
        
        $rco_id = $rco_id;
    } else {
        // Criar novo RCO
        $sql = "INSERT INTO rco (
                ted_id, tipo, execucao_objeto, atividades_previstas, meta_prevista,
                atividades_executadas, meta_executada, dificuldades, medidas,
                comentarios, nome_executante, cargo, status, signature,
                data_criacao, data_atualizacao
                ) VALUES (
                :ted_id, :tipo, :execucao_objeto, :atividades_previstas, :meta_prevista,
                :atividades_executadas, :meta_executada, :dificuldades, :medidas,
                :comentarios, :nome_executante, :cargo, :status, :signature,
                :data_atualizacao, :data_atualizacao
                )";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        
        $rco_id = $pdo->lastInsertId();
    }
    
    // Processar anexos
    if (isset($_FILES['anexos']) && !empty($_FILES['anexos']['name'][0])) {
        $upload_dir = 'anexos_rco/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $total_files = count($_FILES['anexos']['name']);
        
        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['anexos']['error'][$i] === UPLOAD_ERR_OK) {
                $file_name = $_FILES['anexos']['name'][$i];
                $file_tmp = $_FILES['anexos']['tmp_name'][$i];
                $file_size = $_FILES['anexos']['size'][$i];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                
                // Validar extensão
                if (in_array($file_ext, ['pdf', 'zip'])) {
                    // Gerar nome único para o arquivo
                    $timestamp = time();
                    $random = mt_rand(1000, 9999);
                    $new_name = 'rco_' . $rco_id . '_' . $timestamp . '_' . $random . '_' . $i . '.' . $file_ext;
                    $file_path = $upload_dir . $new_name;
                    
                    // Mover arquivo para pasta de destino
                    if (move_uploaded_file($file_tmp, $file_path)) {
                        // Inserir registro na tabela rco_anexos
                        $stmt = $pdo->prepare("INSERT INTO rco_anexos (rco_id, nome_original, nome_arquivo, tamanho, extensao, caminho) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->execute([
                            $rco_id,
                            $file_name,
                            $new_name,
                            $file_size,
                            $file_ext,
                            $file_path
                        ]);
                    }
                } else {
                    // Log de arquivo inválido
                    error_log("Arquivo inválido tentado: {$file_name} (extensão: {$file_ext})");
                }
            }
        }
    }
    
    // Processar arquivos marcados para remoção
    if (isset($_POST['files_to_remove']) && !empty($_POST['files_to_remove'])) {
        $files_to_remove = json_decode($_POST['files_to_remove'], true);
        
        foreach ($files_to_remove as $anexo_id) {
            // Buscar informações do anexo
            $stmt = $pdo->prepare("SELECT nome_arquivo, caminho FROM rco_anexos WHERE id = ? AND rco_id = ?");
            $stmt->execute([$anexo_id, $rco_id]);
            $anexo = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($anexo) {
                // Remover arquivo físico
                if (file_exists($anexo['caminho'])) {
                    unlink($anexo['caminho']);
                }
                
                // Marcar como inativo no banco (soft delete)
                $stmt = $pdo->prepare("UPDATE rco_anexos SET ativo = 0 WHERE id = ?");
                $stmt->execute([$anexo_id]);
            }
        }
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'RCO salvo com sucesso!',
        'data' => ['id' => $rco_id, 'status' => $status]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar RCO: ' . $e->getMessage()]);
}
?>
