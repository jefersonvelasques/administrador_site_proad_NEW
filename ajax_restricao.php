<?php
require_once 'config.php';
verificarLogin();

header('Content-Type: application/json; charset=UTF-8');

$pdo = conectarDB();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'buscar':
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT * FROM restricao WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($item) {
                // Buscar anexos se existirem
                $anexos = [];
                if (!empty($item['anexo'])) {
                    // Se anexo é uma string JSON (múltiplos arquivos)
                    $anexos_data = json_decode($item['anexo'], true);
                    if (is_array($anexos_data)) {
                        $anexos = $anexos_data;
                    } else {
                        // Se é string simples (arquivo único - compatibilidade)
                        $anexos = [$item['anexo']];
                    }
                }
                // Remover valores vazios e duplicatas
                $anexos = array_filter($anexos, function($anexo) {
                    return !empty($anexo) && trim($anexo) !== '';
                });
                $anexos = array_values(array_unique($anexos));
                $item['anexos'] = $anexos;
                
                echo json_encode([
                    'success' => true,
                    'data' => $item
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Restrição não encontrada'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'salvar':
            $id = $_POST['id'] ?? 0;
            $documento_SIAFI = strtoupper(trim($_POST['documento_SIAFI'] ?? ''));
            // Se codigo_restricao estiver vazio (porque select estava disabled), usar o hidden
            $codigo_restricao = intval($_POST['codigo_restricao'] ?? $_POST['codigo_restricao_hidden'] ?? 0);
            $detalhamento = trim($_POST['detalhamento'] ?? '');
            $data_restricao = $_POST['data_restricao'] ?? '';
            $pendente = $_POST['pendente'] ?? 'SIM';
            // Data de registro: usar data atual para novos registros, manter existente para edições
            if ($id > 0) {
                // Edição: buscar data_registro existente
                $stmt = $pdo->prepare("SELECT data_registro FROM restricao WHERE id = ?");
                $stmt->execute([$id]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                $data_registro = $existing['data_registro'] ?? date('Y-m-d');
            } else {
                // Novo registro: usar data atual
                $data_registro = date('Y-m-d');
            }
            $resolucao_restricao = trim($_POST['resolucao_restricao'] ?? '');
            $data_resolucao = $_POST['data_resolucao'] ?? null;
            
            // Validações
            if (empty($documento_SIAFI)) {
                throw new Exception('Documento SIAFI é obrigatório');
            }
            if ($codigo_restricao <= 0) {
                throw new Exception('Código de restrição é obrigatório');
            }
            if (empty($detalhamento)) {
                throw new Exception('Detalhamento é obrigatório');
            }
            if (empty($data_restricao)) {
                throw new Exception('Data da restrição é obrigatória');
            }
            
            // Processar upload de múltiplos arquivos PDF
            $anexos_array = [];
            $upload_dir = 'anexos_restricao/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Se está editando, carregar anexos existentes primeiro
            $old_anexos = [];
            if ($id > 0) {
                $stmt_old = $pdo->prepare("SELECT anexo FROM restricao WHERE id = ?");
                $stmt_old->execute([$id]);
                $old_data = $stmt_old->fetch(PDO::FETCH_ASSOC);
                
                if (!empty($old_data['anexo'])) {
                    $old_anexos_decoded = json_decode($old_data['anexo'], true);
                    if (is_array($old_anexos_decoded)) {
                        $old_anexos = $old_anexos_decoded;
                    } else {
                        $old_anexos = [$old_data['anexo']];
                    }
                }
            }
            
            // Processar novos arquivos enviados
            $new_files_uploaded = [];
            $processed_files = []; // Rastrear arquivos já processados (nome + tamanho como chave)
            
            if (isset($_FILES['anexos']) && !empty($_FILES['anexos']['name'][0])) {
                $total_files = count($_FILES['anexos']['name']);
                
                for ($i = 0; $i < $total_files; $i++) {
                    if ($_FILES['anexos']['error'][$i] === UPLOAD_ERR_OK) {
                        $file_name = $_FILES['anexos']['name'][$i];
                        $file_tmp = $_FILES['anexos']['tmp_name'][$i];
                        $file_size = $_FILES['anexos']['size'][$i];
                        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                        
                        // Criar chave única para o arquivo (nome + tamanho)
                        $file_key = $file_name . '_' . $file_size;
                        
                        // Verificar se este arquivo já foi processado (evitar duplicatas)
                        if (isset($processed_files[$file_key])) {
                            continue; // Pular arquivo duplicado
                        }
                        $processed_files[$file_key] = true;
                        
                        // Validar apenas PDF
                        if ($file_ext === 'pdf') {
                            $timestamp = time();
                            $random = mt_rand(1000, 9999);
                            // Para novos registros, usar timestamp temporário, depois atualizar com ID real
                            $new_name = 'restricao_' . ($id > 0 ? $id : 'temp_' . $timestamp) . '_' . $timestamp . '_' . $random . '_' . $i . '.pdf';
                            $file_path = $upload_dir . $new_name;
                            
                            if (move_uploaded_file($file_tmp, $file_path)) {
                                $new_files_uploaded[] = $new_name;
                            }
                        }
                    }
                }
            }
            
            // Adicionar apenas novos arquivos ao array (não duplicar)
            $anexos_array = array_merge($old_anexos, $new_files_uploaded);
            
            // Remover duplicatas do array (já mesclado acima)
            $anexos_array = array_values(array_unique($anexos_array));
            
            // Converter array de anexos para JSON
            $anexo_json = !empty($anexos_array) ? json_encode($anexos_array, JSON_UNESCAPED_UNICODE) : null;
            
            // Se pendente = NÃO, validar campos de resolução
            if ($pendente === 'NÃO') {
                if (empty($resolucao_restricao)) {
                    throw new Exception('Resolução da restrição é obrigatória quando pendente = NÃO');
                }
                if (empty($data_resolucao)) {
                    throw new Exception('Data de resolução é obrigatória quando pendente = NÃO');
                }
            } else {
                // Se pendente = SIM, limpar campos de resolução
                $resolucao_restricao = null;
                $data_resolucao = null;
            }
            
            if ($id > 0) {
                // Atualizar
                $stmt = $pdo->prepare("
                    UPDATE restricao 
                    SET documento_SIAFI = ?, codigo_restricao = ?, detalhamento = ?, 
                        data_restricao = ?, anexo = ?, pendente = ?, 
                        resolucao_restricao = ?, data_resolucao = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $documento_SIAFI, $codigo_restricao, $detalhamento,
                    $data_restricao, $anexo_json, $pendente,
                    $resolucao_restricao, $data_resolucao, $id
                ]);
                $message = 'Restrição atualizada com sucesso!';
            } else {
                // Inserir - para novos registros, inserir primeiro sem anexos, depois atualizar com nomes corretos
                $stmt = $pdo->prepare("
                    INSERT INTO restricao 
                    (documento_SIAFI, codigo_restricao, detalhamento, data_restricao, 
                     anexo, pendente, data_registro, resolucao_restricao, data_resolucao) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                
                // Inserir com anexos vazios primeiro (será atualizado depois com nomes corretos)
                $stmt->execute([
                    $documento_SIAFI, $codigo_restricao, $detalhamento, $data_restricao,
                    null, $pendente, $data_registro, $resolucao_restricao, $data_resolucao
                ]);
                
                // Se houver anexos com nome temporário, renomear com ID real
                $new_id = $pdo->lastInsertId();
                if ($new_id > 0 && !empty($anexos_array)) {
                    $updated_anexos = [];
                    
                    foreach ($anexos_array as $anexo) {
                        // Se o nome contém 'temp_', renomear o arquivo
                        if (strpos($anexo, 'restricao_temp_') === 0) {
                            $old_path = $upload_dir . $anexo;
                            
                            // Extrair partes do nome: restricao_temp_TIMESTAMP_TIMESTAMP_RANDOM_INDEX.pdf
                            $parts = explode('_', $anexo);
                            if (count($parts) >= 6) {
                                // restricao_temp_TIMESTAMP_TIMESTAMP_RANDOM_INDEX.pdf
                                // Mudar para: restricao_ID_TIMESTAMP_TIMESTAMP_RANDOM_INDEX.pdf
                                $new_name = 'restricao_' . $new_id . '_' . $parts[2] . '_' . $parts[3] . '_' . $parts[4] . '_' . $parts[5];
                            } else {
                                // Fallback: substituição simples
                                $new_name = str_replace('restricao_temp_', 'restricao_' . $new_id . '_', $anexo);
                            }
                            $new_path = $upload_dir . $new_name;
                            
                            if (file_exists($old_path)) {
                                if (rename($old_path, $new_path)) {
                                    // Adicionar apenas o novo nome (não o antigo)
                                    $updated_anexos[] = $new_name;
                                } else {
                                    // Se falhar ao renomear, manter o nome original
                                    $updated_anexos[] = $anexo;
                                }
                            }
                            // Se arquivo não existe, não adicionar (já foi processado ou não existe)
                        } else {
                            // Arquivo já tem nome correto (não é temporário)
                            $updated_anexos[] = $anexo;
                        }
                    }
                    
                    // Remover duplicatas e valores vazios
                    $updated_anexos = array_filter($updated_anexos, function($a) {
                        return !empty($a) && trim($a) !== '';
                    });
                    $updated_anexos = array_values(array_unique($updated_anexos));
                    
                    // Atualizar o registro com os nomes corretos dos arquivos
                    if (!empty($updated_anexos)) {
                        $anexo_json_updated = json_encode($updated_anexos, JSON_UNESCAPED_UNICODE);
                        $stmt_update = $pdo->prepare("UPDATE restricao SET anexo = ? WHERE id = ?");
                        $stmt_update->execute([$anexo_json_updated, $new_id]);
                    }
                }
                
                $message = 'Restrição cadastrada com sucesso!';
            }
            
            echo json_encode([
                'success' => true,
                'message' => $message
            ], JSON_UNESCAPED_UNICODE);
            break;
            
        case 'excluir':
            $id = $_POST['id'] ?? 0;
            
            if ($id <= 0) {
                throw new Exception('ID inválido');
            }
            
            // Verificar se a restrição está resolvida (pendente = NÃO)
            $stmt = $pdo->prepare("SELECT pendente FROM restricao WHERE id = ?");
            $stmt->execute([$id]);
            $restricao = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$restricao) {
                throw new Exception('Restrição não encontrada');
            }
            
            if ($restricao['pendente'] === 'NÃO') {
                throw new Exception('Não é possível excluir uma restrição que já foi resolvida');
            }
            
            // Buscar anexos para excluir arquivos
            $stmt = $pdo->prepare("SELECT anexo FROM restricao WHERE id = ?");
            $stmt->execute([$id]);
            $restricao_anexos = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($restricao_anexos && !empty($restricao_anexos['anexo'])) {
                $anexos = json_decode($restricao_anexos['anexo'], true);
                if (is_array($anexos)) {
                    foreach ($anexos as $anexo) {
                        $file_path = 'anexos_restricao/' . $anexo;
                        if (file_exists($file_path)) {
                            unlink($file_path);
                        }
                    }
                } else {
                    $file_path = 'anexos_restricao/' . $restricao_anexos['anexo'];
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
            
            $stmt = $pdo->prepare("DELETE FROM restricao WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Restrição excluída com sucesso!'
            ], JSON_UNESCAPED_UNICODE);
            break;
            
        default:
            throw new Exception('Ação inválida');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>

