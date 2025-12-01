<?php
/**
 * SCRIPT MASTER DE CORREÇÃO DE ACENTUAÇÃO
 * 
 * Este script corrige todos os problemas de encoding/acentuação na tabela com_oficial
 * Pode ser executado sempre que necessário após importação de dados
 * 
 * Uso: php corrigir_acentuacao_master.php
 */

require_once 'config.php';

try {
    $pdo = conectarDB();
    
    echo "\n";
    echo str_repeat('=', 80) . "\n";
    echo "   CORREÇÃO MASTER DE ACENTUAÇÃO - TABELA COM_OFICIAL\n";
    echo str_repeat('=', 80) . "\n\n";
    
    $total_geral = 0;
    
    // ========================================================================
    // FASE 1: Correção de bytes corrompidos (encoding duplo UTF-8)
    // ========================================================================
    echo "FASE 1: Corrigindo bytes corrompidos...\n";
    echo str_repeat('-', 80) . "\n";
    
    $correcoes_bytes = [
        // ção corrompido → ção correto (padrão 1)
        hex2bin('c3a3c287c3a3c29a6f') => 'ção',
        
        // ção corrompido → ção correto (padrão 2)
        hex2bin('c3a3e280a1c3a3c5a16f') => 'ção',
        hex2bin('c3a3e280a1c3a3c5a1') => 'ç',
        
        // ção corrompido → ção correto (padrão 3 - ÃÃO maiúsculo)
        hex2bin('c3a3c287c3a3c2824f') => 'ÇÃO',
        hex2bin('c3a3c287c3a3c282') => 'Ç',
        
        // ções corrompido → ções correto (padrão 1)
        hex2bin('c3a3c287c3aa6573') => 'ções',
        hex2bin('c3a3c287c3aa') => 'çõ',
        
        // ções corrompido → ções correto (padrão 2)
        hex2bin('c3a3e280a1c3aa6573') => 'ções',
        hex2bin('c3a3e280a1c3aa') => 'çõ',
        
        // ços corrompido → ços correto  
        hex2bin('c3a3c2876f73') => 'ços',
        
        // ç corrompido genérico → ç correto (importante: depois dos padrões específicos)
        hex2bin('c3a3c287') => 'ç',
        
        // ão corrompido → ão correto (União, orientação)
        hex2bin('c3a3c5a16f') => 'ão',
        hex2bin('c3a3c5a1') => 'ã',
        
        // até corrompido → até correto
        hex2bin('6174c3a3e280b0') => 'até',
        hex2bin('c3a3e280b0') => 'é',
        
        // ên corrompido → ên correto (providências, ausência)
        hex2bin('c3a16e6e636961') => 'ência',
        hex2bin('c3a16e6e') => 'ên',
        
        // í corrompido → í correto
        hex2bin('c3a3c28d') => 'í',
        
        // é corrompido → é correto
        hex2bin('c3a3c289') => 'é',
        
        // ó corrompido → ó correto (Pós)
        hex2bin('c3a1e2809de2809a') => 'ó',
        
        // ê corrompido → ê correto
        hex2bin('c3aa') => 'ê',
        
        // Números (º, ª)
        'áº' => 'º',
        'Âº' => 'º',
        'âº' => 'º',
        'Ná' => 'Nº',
        'ná' => 'nº',
        
        // Parágrafo (§) corrompido
        hex2bin('37c3a1c296c291') => '§ 7º',
        hex2bin('c296c291') => 'º',
        hex2bin('c296') => '§',
    ];
    
    foreach ($correcoes_bytes as $errado => $correto) {
        $stmt = $pdo->prepare("
            UPDATE com_oficial 
            SET assunto = REPLACE(assunto, :errado, :correto)
            WHERE assunto LIKE CONCAT('%', :errado_like, '%')
        ");
        
        $stmt->execute(['errado' => $errado, 'correto' => $correto, 'errado_like' => $errado]);
        
        $count = $stmt->rowCount();
        if ($count > 0) {
            echo "  ✓ Corrigido → '$correto': $count registro(s)\n";
            $total_geral += $count;
        }
    }
    
    echo "\n";
    
    // ========================================================================
    // FASE 2: Correção de padrões específicos conhecidos
    // ========================================================================
    echo "FASE 2: Corrigindo padrões específicos...\n";
    echo str_repeat('-', 80) . "\n";
    
    $correcoes_especificas = [
        // Padrões de não
        'nãšo' => 'não',
        'Nãšo' => 'Não',
        
        // Padrões de Análise
        'Anºlise' => 'Análise',
        'anºlise' => 'análise',
        
        // Padrões de âmbito
        'Ómbito' => 'âmbito',
        'éMBITO' => 'ÂMBITO',
        
        // Padrões diversos
        'MinistÉrio' => 'Ministério',
        'exercÍcio' => 'exercício',
        'Dispêe' => 'Dispõe',
        
        // Padrões de ção/ções específicos
        'operaÇÚo' => 'operação',
        'EducaÇÚo' => 'Educação',
        'AdministraÇÚo' => 'Administração',
        'contrataÇÚo' => 'contratação',
        'programaÇÚo' => 'programação',
        'execuÇÚo' => 'execução',
        
        // Padrões de preços/serviços
        'preÇos' => 'preços',
        'serviÇos' => 'serviços',
        'orÇamentária' => 'orçamentária',
        'Orãamentárias' => 'Orçamentárias',
        'orãamentárias' => 'orçamentárias',
        'Orãament' => 'Orçament',
        'orãament' => 'orçament',
        
        // Padrões de Ciência
        'Ciánncia' => 'Ciência',
        'ciánncia' => 'ciência',
        'Tecnolá"gica' => 'Tecnológica',
        'tecnolá"gica' => 'tecnológica',
        
        // Padrões de ência
        'providánncias' => 'providências',
        'Providánncias' => 'Providências',
        'Ausánncia' => 'Ausência',
        'ausánncia' => 'ausência',
        
        // Padrões de União
        'Uniãšo' => 'União',
        'uniãšo' => 'união',
        
        // Padrões de Orçamento
        'Orã‡amentos' => 'Orçamentos',
        'orã‡amentos' => 'orçamentos',
        'Orã‡amento' => 'Orçamento',
        'orã‡amento' => 'orçamento',
        
        // Padrões de órgãos
        'órgãšos' => 'órgãos',
        'Órgãšos' => 'Órgãos',
        
        // Padrões genéricos
        'ãç' => 'ç',
        'Ãç' => 'Ç',
        'ãš' => 'ã',
        'Ãš' => 'Ã',
        
        // Parágrafo específicos
        '7á' => '§ 7º',
        'º 7á' => '§ 7º',
        'º § 7º' => '§ 7º',
        
        // Correções de duplicações
        'Nºº' => 'Nº',
        'nºº' => 'nº',
        
        // Crases
        'Complementação á' => 'Complementação à',
        'complementação á' => 'complementação à',
        
        // Correções de palavras específicas
        'Relatário' => 'Relatório',
        'relatário' => 'relatório',
        'máveis' => 'móveis',
        'Máveis' => 'Móveis',
        'árgãos' => 'órgãos',
        'Árgãos' => 'Órgãos',
        'ãrgão' => 'órgão',
        'Ãrgão' => 'Órgão',
        'práprias' => 'próprias',
        'Práprias' => 'Próprias',
        'prápria' => 'própria',
        'Prápria' => 'Própria',
        'leilã' => 'leilão',
        'Leilã' => 'Leilão',
        'Acárdão' => 'Acórdão',
        'acárdão' => 'acórdão',
    ];
    
    foreach ($correcoes_especificas as $errado => $correto) {
        $stmt = $pdo->prepare("
            UPDATE com_oficial 
            SET assunto = REPLACE(assunto, :errado, :correto)
            WHERE assunto LIKE CONCAT('%', :errado_like, '%')
        ");
        
        $stmt->execute(['errado' => $errado, 'correto' => $correto, 'errado_like' => $errado]);
        
        $count = $stmt->rowCount();
        if ($count > 0) {
            echo "  ✓ '$errado' → '$correto': $count registro(s)\n";
            $total_geral += $count;
        }
    }
    
    echo "\n" . str_repeat('=', 80) . "\n";
    echo "  TOTAL DE REGISTROS CORRIGIDOS: $total_geral\n";
    echo str_repeat('=', 80) . "\n\n";
    
    // Verificação final
    if ($total_geral > 0) {
        echo "VERIFICAÇÃO: Exibindo 5 registros recentes...\n\n";
        $stmt = $pdo->query("SELECT id, LEFT(assunto, 100) as assunto FROM com_oficial ORDER BY id DESC LIMIT 5");
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($resultados as $i => $r) {
            echo ($i + 1) . ". ID {$r['id']}: {$r['assunto']}...\n";
        }
    } else {
        echo "✓ Nenhum problema encontrado! Dados já estão corretos.\n";
    }
    
    echo "\n" . str_repeat('=', 80) . "\n";
    echo "  CORREÇÃO CONCLUÍDA COM SUCESSO!\n";
    echo str_repeat('=', 80) . "\n\n";
    
} catch (Exception $e) {
    echo "\n❌ ERRO: " . $e->getMessage() . "\n\n";
    exit(1);
}
?>

