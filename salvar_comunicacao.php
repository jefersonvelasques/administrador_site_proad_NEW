<?php
header('Content-Type: application/json; charset=utf-8');

// Desabilitar exibição de erros para produção
error_reporting(0);
ini_set('display_errors', 0);

// Incluir arquivo de configuração
require_once 'config.php';

try {
    $pdo = conectarDB();
    
    // Validar campos obrigatórios
    $requiredFields = ['numero', 'tipo', 'emitente', 'publicacao', 'assunto'];
    $validationErrors = [];
    
    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            $validationErrors[$field] = 'Este campo é obrigatório';
        }
    }
    
    if (!empty($validationErrors)) {
        echo json_encode([
            'success' => false,
            'message' => 'Preencha todos os campos obrigatórios',
            'validation_errors' => $validationErrors
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    // Obter dados do formulário
    $numero = trim($_POST['numero']);
    $tipo = trim($_POST['tipo']);
    $emitente = trim($_POST['emitente']);
    $publicacao = $_POST['publicacao'];
    $assunto = trim($_POST['assunto']);
    $linkredirect = isset($_POST['linkredirect']) ? trim($_POST['linkredirect']) : '';
    
    // Garantir encoding correto para português
    $assunto = mb_convert_encoding($assunto, 'UTF-8', 'auto');
    $numero = mb_convert_encoding($numero, 'UTF-8', 'auto');
    $tipo = mb_convert_encoding($tipo, 'UTF-8', 'auto');
    $emitente = mb_convert_encoding($emitente, 'UTF-8', 'auto');
    $linkredirect = mb_convert_encoding($linkredirect, 'UTF-8', 'auto');
    
    // Processar upload de arquivo
    $linkdoc = '';
    if (isset($_FILES['linkdoc']) && $_FILES['linkdoc']['error'] == 0) {
        $anexos_dir = 'anexos_comunicação';
        if (!is_dir($anexos_dir)) {
            mkdir($anexos_dir, 0755, true);
        }
        
        $extensao = pathinfo($_FILES['linkdoc']['name'], PATHINFO_EXTENSION);
        $nome_arquivo = 'comunicacao_' . time() . '_' . rand(1000, 9999) . '.' . $extensao;
        $caminho_arquivo = $anexos_dir . '/' . $nome_arquivo;
        
        if (move_uploaded_file($_FILES['linkdoc']['tmp_name'], $caminho_arquivo)) {
            $linkdoc = $nome_arquivo;
        }
    }
    
    // Inserir no banco de dados
    $stmt = $pdo->prepare("
        INSERT INTO com_oficial (numero, tipo, emitente, publicacao, assunto, linkdoc, linkredirect) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $numero,
        $tipo,
        $emitente,
        $publicacao,
        $assunto,
        $linkdoc,
        $linkredirect
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Comunicação oficial cadastrada com sucesso'
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao cadastrar comunicação oficial: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
