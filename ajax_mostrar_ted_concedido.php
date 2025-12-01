<?php
header('Content-Type: application/json; charset=utf-8');

// Desabilitar exibição de erros para produção
error_reporting(0);
ini_set('display_errors', 0);

// Incluir arquivo de configuração
require_once 'config.php';

try {
    // Verificar se o ID foi enviado
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        throw new Exception('ID do TED não fornecido');
    }
    
    $id = intval($_POST['id']);
    
    $pdo = conectarDB();
    
    // Verificar se o campo executante_ifms existe
    $stmt = $pdo->query("SHOW COLUMNS FROM teds_concedidos LIKE 'executante_ifms'");
    $tem_executante_ifms = $stmt->fetch() !== false;
    
    // Construir consulta baseada na estrutura da tabela
    if ($tem_executante_ifms) {
        $sql = "
            SELECT 
                id, numero_termo, numero_siafi, proponente, titulo_objeto_despesa, 
                situacao_documento, coordenacao, tipo_aplicacao, executante_ifms, plataforma, vigencia_inicial, 
                vigencia_final, valor_firmado, valor_executado, processo_suap, 
                link_processo_suap, data_rco, link_drive_rco, plano_trabalho_aprovado, 
                termo_aprovado, created_at, updated_at
            FROM teds_concedidos 
            WHERE id = ?
        ";
    } else {
        $sql = "
            SELECT 
                id, numero_termo, numero_siafi, proponente, titulo_objeto_despesa, 
                situacao_documento, coordenacao, tipo_aplicacao, plataforma, vigencia_inicial, 
                vigencia_final, valor_firmado, valor_executado, processo_suap, 
                link_processo_suap, data_rco, link_drive_rco, plano_trabalho_aprovado, 
                termo_aprovado, created_at, updated_at
            FROM teds_concedidos 
            WHERE id = ?
        ";
    }
    
    // Buscar dados do TED
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([$id]);
    $ted = $stmt->fetch();
    
    if (!$ted) {
        throw new Exception('TED não encontrado');
    }
    
    // Formatar dados para exibição
    $dados = [
        'id' => $ted['id'],
        'numero_termo' => $ted['numero_termo'],
        'numero_siafi' => $ted['numero_siafi'] ?: 'Não informado',
        'proponente' => $ted['proponente'],
        'titulo_objeto' => $ted['titulo_objeto_despesa'],
        'situacao' => $ted['situacao_documento'],
        'coordenacao' => $ted['coordenacao'] ?: 'Não informado',
        'tipo_aplicacao' => $ted['tipo_aplicacao'] ?: 'Não informado',
        'executante_ifms' => $tem_executante_ifms ? ($ted['executante_ifms'] ?: 'Não informado') : 'Campo não disponível',
        'plataforma' => $ted['plataforma'] ?: 'Não informado',
        'vigencia_inicial' => $ted['vigencia_inicial'] ? date('d/m/Y', strtotime($ted['vigencia_inicial'])) : 'Não informado',
        'vigencia_final' => $ted['vigencia_final'] ? date('d/m/Y', strtotime($ted['vigencia_final'])) : 'Não informado',
        'valor_firmado' => $ted['valor_firmado'] ? 'R$ ' . number_format($ted['valor_firmado'], 2, ',', '.') : 'R$ 0,00',
        'valor_executado' => $ted['valor_executado'] ? 'R$ ' . number_format($ted['valor_executado'], 2, ',', '.') : 'R$ 0,00',
        'processo_suap' => $ted['processo_suap'] ?: 'Não informado',
        'link_processo_suap' => $ted['link_processo_suap'] ?: 'Não informado',
        'data_rco' => $ted['data_rco'] ? date('d/m/Y', strtotime($ted['data_rco'])) : 'Não informado',
        'link_drive_rco' => $ted['link_drive_rco'] ?: 'Não informado',
        'plano_trabalho_aprovado' => $ted['plano_trabalho_aprovado'] ?: 'Não informado',
        'termo_aprovado' => $ted['termo_aprovado'] ?: 'Não informado',
        'created_at' => $ted['created_at'] ? date('d/m/Y H:i', strtotime($ted['created_at'])) : 'Não informado',
        'updated_at' => $ted['updated_at'] ? date('d/m/Y H:i', strtotime($ted['updated_at'])) : 'Não informado'
    ];
    
    echo json_encode([
        'success' => true,
        'data' => $dados
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>