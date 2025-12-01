<?php
header('Content-Type: application/json; charset=utf-8');

// Desabilitar exibição de erros para produção
error_reporting(0);
ini_set('display_errors', 0);

try {
    require_once 'config.php';
    
    // Verificar se foi enviado um arquivo
    if (!isset($_FILES['arquivoSimec']) || $_FILES['arquivoSimec']['error'] !== 0) {
        throw new Exception('Nenhum arquivo foi enviado ou ocorreu um erro no upload');
    }
    
    $arquivo = $_FILES['arquivoSimec'];
    
    // Validar extensão
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    if ($extensao !== 'xls') {
        throw new Exception('Apenas arquivos .xls são aceitos');
    }
    
    // Criar diretório se não existir
    $diretorio = 'arquivo_simec_atualizar';
    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0755, true);
    }
    
    // Gerar nome do arquivo com data no final
    $dataAtual = date('Y-m-d_H-i-s');
    $nomeOriginal = pathinfo($arquivo['name'], PATHINFO_FILENAME);
    $nomeArquivo = $nomeOriginal . '_' . $dataAtual . '.xls';
    $caminhoArquivo = $diretorio . '/' . $nomeArquivo;
    
    // Verificar se arquivo já foi processado
    if (strpos($nomeOriginal, '_processado_') !== false) {
        throw new Exception('Não é possível processar arquivos que já foram processados anteriormente');
    }
    
    // Mover arquivo para o diretório
    if (!move_uploaded_file($arquivo['tmp_name'], $caminhoArquivo)) {
        throw new Exception('Erro ao salvar o arquivo. Verifique as permissões da pasta arquivo_simec_atualizar');
    }
    
    // Verificar se o arquivo foi salvo corretamente
    if (!file_exists($caminhoArquivo)) {
        throw new Exception('Arquivo não foi salvo corretamente na pasta');
    }
    
    // Processar o arquivo Excel
    $resultado = processarArquivoExcel($caminhoArquivo);
    
    // Renomear arquivo após processamento bem-sucedido
    $dataProcessamento = date('Y-m-d_H-i-s');
    $nomeProcessado = $nomeOriginal . '_processado_' . $dataProcessamento . '.xls';
    $caminhoProcessado = $diretorio . '/' . $nomeProcessado;
    
    // Verificar se o arquivo ainda existe antes de renomear
    if (file_exists($caminhoArquivo)) {
        if (!rename($caminhoArquivo, $caminhoProcessado)) {
            throw new Exception('Erro ao renomear arquivo após processamento');
        }
    } else {
        throw new Exception('Arquivo não encontrado para renomeação');
    }
    
    // Registrar última atualização
    registrarUltimaAtualizacao($dataAtual, $resultado['totalProcessados'], $resultado['totalAtualizados'], $nomeProcessado);
    
    echo json_encode([
        'success' => true,
        'message' => 'Arquivo processado com sucesso',
        'log' => $resultado['log'],
        'totalProcessados' => $resultado['totalProcessados'],
        'totalAtualizados' => $resultado['totalAtualizados'],
        'arquivoProcessado' => $nomeProcessado
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

function processarArquivoExcel($caminhoArquivo) {
    $log = [];
    $totalProcessados = 0;
    $totalAtualizados = 0;
    
    try {
        $pdo = conectarDB();
        
        // Ler o arquivo como HTML diretamente
        $conteudoArquivo = file_get_contents($caminhoArquivo);
        
        if (empty($conteudoArquivo)) {
            throw new Exception('Arquivo vazio ou não pode ser lido');
        }
        
        // Extrair todas as linhas de dados do HTML
        $linhasDados = extrairLinhasDadosHTML($conteudoArquivo);
        
        if (empty($linhasDados)) {
            throw new Exception('Nenhum dado encontrado no arquivo');
        }
        
        $log[] = [
            'type' => 'info',
            'message' => 'Processando arquivo SIMEC com estrutura HTML conhecida'
        ];
        
        $log[] = [
            'type' => 'info',
            'message' => 'Encontradas ' . count($linhasDados) . ' linhas de dados para processar'
        ];
        
        $log[] = [
            'type' => 'info',
            'message' => 'Iniciando processamento do arquivo...'
        ];
        
        // Processar cada linha de dados
        foreach ($linhasDados as $linhaDados) {
            $termo = $linhaDados['termo'];
            $situacaoDocumento = $linhaDados['situacao_documento'];
            $vigenciaInicial = $linhaDados['vigencia_inicial'];
            $vigenciaFinal = $linhaDados['vigencia_final'];
            
            if (empty($termo) || !is_numeric($termo)) {
                continue;
            }
            
            $totalProcessados++;
            
            // Verificar se o termo existe na tabela teds
            $stmt = $pdo->prepare("SELECT id, situacao_documento, vigencia_inicial, vigencia_final FROM teds WHERE numero_termo = ?");
            $stmt->execute([$termo]);
            $registroExistente = $stmt->fetch();
            
            if (!$registroExistente) {
                $log[] = [
                    'type' => 'warning',
                    'message' => "Termo {$termo} não encontrado na tabela TEDs - ignorando"
                ];
                continue;
            }
            
            // Verificar se há mudanças para atualizar
            $atualizacoes = [];
            $valores = [];
            
            if ($situacaoDocumento && $situacaoDocumento !== $registroExistente['situacao_documento']) {
                $atualizacoes[] = "situacao_documento = ?";
                $valores[] = $situacaoDocumento;
            }
            
            if ($vigenciaInicial && $vigenciaInicial !== $registroExistente['vigencia_inicial']) {
                $atualizacoes[] = "vigencia_inicial = ?";
                $valores[] = formatarData($vigenciaInicial);
            }
            
            if ($vigenciaFinal && $vigenciaFinal !== $registroExistente['vigencia_final']) {
                $atualizacoes[] = "vigencia_final = ?";
                $valores[] = formatarData($vigenciaFinal);
            }
            
            if (!empty($atualizacoes)) {
                $valores[] = $registroExistente['id'];
                
                $sql = "UPDATE teds SET " . implode(', ', $atualizacoes) . " WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                
                if ($stmt->execute($valores)) {
                    $totalAtualizados++;
                    $log[] = [
                        'type' => 'success',
                        'message' => "Termo {$termo} atualizado com sucesso"
                    ];
                } else {
                    $log[] = [
                        'type' => 'warning',
                        'message' => "Erro ao atualizar termo {$termo}"
                    ];
                }
            } else {
                $log[] = [
                    'type' => 'info',
                    'message' => "Termo {$termo} já está atualizado - nenhuma mudança necessária"
                ];
            }
        }
        
        $log[] = [
            'type' => 'success',
            'message' => "Processamento concluído! Total processados: {$totalProcessados}, Total atualizados: {$totalAtualizados}"
        ];
        
    } catch (Exception $e) {
        $log[] = [
            'type' => 'error',
            'message' => 'Erro durante processamento: ' . $e->getMessage()
        ];
        throw $e;
    }
    
    return [
        'log' => $log,
        'totalProcessados' => $totalProcessados,
        'totalAtualizados' => $totalAtualizados
    ];
}

function extrairLinhasDadosHTML($conteudoHTML) {
    $linhasDados = [];
    
    // Encontrar todas as linhas <tr> que contêm dados (não cabeçalho)
    // Capturar termos de 3-5 dígitos para incluir termos como 642
    preg_match_all('/<tr>\s*<td[^>]*>(\d{3,5})<\/td>.*?<\/tr>/s', $conteudoHTML, $matches, PREG_SET_ORDER);
    
    foreach ($matches as $match) {
        $linhaCompleta = $match[0];
        
        // Extrair termo (3-5 dígitos para incluir termos como 642)
        preg_match('/<td[^>]*>(\d{3,5})<\/td>/', $linhaCompleta, $termoMatch);
        $termo = $termoMatch[1] ?? '';
        
        // Extrair situação documento (6ª coluna após o termo)
        preg_match_all('/<td[^>]*>(.*?)<\/td>/', $linhaCompleta, $celulas);
        $situacaoDocumento = '';
        $vigenciaInicial = '';
        $vigenciaFinal = '';
        
        if (count($celulas[1]) >= 7) {
            $situacaoDocumento = strip_tags($celulas[1][6]);
            $situacaoDocumento = html_entity_decode($situacaoDocumento, ENT_QUOTES, 'UTF-8');
            $situacaoDocumento = corrigirAcentos($situacaoDocumento);
            $situacaoDocumento = trim($situacaoDocumento);
        }
        
        if (count($celulas[1]) >= 9) {
            $vigenciaInicial = strip_tags($celulas[1][8]);
            $vigenciaInicial = html_entity_decode($vigenciaInicial, ENT_QUOTES, 'UTF-8');
            $vigenciaInicial = trim($vigenciaInicial);
        }
        
        if (count($celulas[1]) >= 10) {
            $vigenciaFinal = strip_tags($celulas[1][9]);
            $vigenciaFinal = html_entity_decode($vigenciaFinal, ENT_QUOTES, 'UTF-8');
            $vigenciaFinal = trim($vigenciaFinal);
        }
        
        if (!empty($termo)) {
            $linhasDados[] = [
                'termo' => $termo,
                'situacao_documento' => $situacaoDocumento,
                'vigencia_inicial' => $vigenciaInicial,
                'vigencia_final' => $vigenciaFinal
            ];
        }
    }
    
    return $linhasDados;
}

function extrairDadosCelula($conteudoCelula) {
    // Se não contém HTML, retornar como está
    if (strpos($conteudoCelula, '<td') === false) {
        return trim($conteudoCelula);
    }
    
    // Extrair conteúdo entre tags <td>
    if (preg_match('/<td[^>]*>(.*?)<\/td>/i', $conteudoCelula, $matches)) {
        $conteudo = $matches[1];
        // Remover tags HTML restantes e limpar
        $conteudo = strip_tags($conteudo);
        $conteudo = html_entity_decode($conteudo, ENT_QUOTES, 'UTF-8');
        $conteudo = trim($conteudo);
        
        // Se o conteúdo ainda contém HTML ou é muito longo, pode ser um erro de parsing
        if (strlen($conteudo) > 100 || strpos($conteudo, '<') !== false) {
            return '';
        }
        
        return $conteudo;
    }
    
    return '';
}

function encontrarIndicesColunas($cabecalhos) {
    $indices = [
        'termo' => null,
        'situacao_documento' => null,
        'vigencia_inicial' => null,
        'vigencia_fim' => null
    ];
    
    // Mapear possíveis nomes de colunas
    $mapeamento = [
        'termo' => ['termo', 'numero_termo', 'termo_de_execucao'],
        'situacao_documento' => ['situacao documento', 'situacao_documento', 'situação documento', 'status documento'],
        'vigencia_inicial' => ['vigencia inicial', 'vigencia_inicial', 'vigência inicial', 'data inicial'],
        'vigencia_fim' => ['vigencia fim', 'vigencia_fim', 'vigência fim', 'data fim', 'vigencia final', 'vigencia_final']
    ];
    
    foreach ($cabecalhos as $indice => $cabecalho) {
        $cabecalhoLimpo = strtolower(trim($cabecalho));
        
        foreach ($mapeamento as $campo => $variacoes) {
            if (in_array($cabecalhoLimpo, $variacoes)) {
                $indices[$campo] = $indice;
                break;
            }
        }
    }
    
    return $indices;
}

function formatarData($data) {
    // Tentar diferentes formatos de data
    $formatos = [
        'd/m/Y',
        'Y-m-d',
        'd-m-Y',
        'Y/m/d',
        'd.m.Y'
    ];
    
    foreach ($formatos as $formato) {
        $dataFormatada = DateTime::createFromFormat($formato, $data);
        if ($dataFormatada !== false) {
            return $dataFormatada->format('Y-m-d');
        }
    }
    
    // Se não conseguir formatar, retornar a data original
    return $data;
}

function registrarUltimaAtualizacao($data, $totalProcessados, $totalAtualizados, $arquivoProcessado = null) {
    try {
        $pdo = conectarDB();
        
        // Criar tabela de log se não existir
        $sql = "CREATE TABLE IF NOT EXISTS log_atualizacao_simec (
            id INT AUTO_INCREMENT PRIMARY KEY,
            data_atualizacao DATETIME NOT NULL,
            total_processados INT NOT NULL,
            total_atualizados INT NOT NULL,
            arquivo VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
        
        // Usar nome do arquivo processado se fornecido, senão usar nome padrão
        $nomeArquivo = $arquivoProcessado ?: "simec_{$data}.xls";
        
        // Inserir registro da atualização
        $stmt = $pdo->prepare("
            INSERT INTO log_atualizacao_simec (data_atualizacao, total_processados, total_atualizados, arquivo) 
            VALUES (NOW(), ?, ?, ?)
        ");
        $stmt->execute([$totalProcessados, $totalAtualizados, $nomeArquivo]);
        
    } catch (Exception $e) {
        // Log do erro, mas não falhar o processo principal
        error_log("Erro ao registrar atualização SIMEC: " . $e->getMessage());
    }
}

function corrigirAcentos($texto) {
    // Se o texto já está em UTF-8 correto, retornar como está
    if (mb_check_encoding($texto, 'UTF-8')) {
        // Verificar se contém caracteres corrompidos comuns
        if (strpos($texto, '��') === false && strpos($texto, '�') === false) {
            return $texto;
        }
    }
    
    // Tentar converter de ISO-8859-1 para UTF-8
    $textoConvertido = mb_convert_encoding($texto, 'UTF-8', 'ISO-8859-1');
    
    // Se ainda houver problemas, fazer mapeamento manual de caracteres comuns corrompidos
    $mapa = [
        'Execu��o' => 'Execução',
        'Educa��o' => 'Educação',
        'Tecnol�gica' => 'Tecnológica',
        'Constru��o' => 'Construção',
        'Tr�s' => 'Três',
        '��' => 'ç',
        '�' => 'ã',
    ];
    
    foreach ($mapa as $errado => $correto) {
        $textoConvertido = str_replace($errado, $correto, $textoConvertido);
    }
    
    return $textoConvertido;
}
?>
