<?php
require_once 'config.php';
verificarLogin();

$rco_id = intval($_GET['rco_id'] ?? 0);
$file_name = $_GET['file'] ?? '';

if ($rco_id <= 0 || empty($file_name)) {
    http_response_code(404);
    exit('Arquivo não encontrado');
}

try {
    $pdo = conectarDB();
    
    // Buscar dados do anexo diretamente da tabela rco_anexos
    $stmt = $pdo->prepare("SELECT ra.*, r.id as rco_id FROM rco_anexos ra 
                          INNER JOIN rco r ON ra.rco_id = r.id 
                          WHERE ra.rco_id = ? AND ra.nome_arquivo = ? AND ra.ativo = 1");
    $stmt->execute([$rco_id, $file_name]);
    $file_info = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$file_info) {
        http_response_code(404);
        exit('Arquivo não encontrado');
    }
    
    $file_path = $file_info['caminho'];
    
    if (!file_exists($file_path)) {
        http_response_code(404);
        exit('Arquivo físico não encontrado');
    }
    
    // Determinar tipo MIME
    $mime_type = 'application/octet-stream';
    if ($file_info['extensao'] === 'pdf') {
        $mime_type = 'application/pdf';
    } elseif ($file_info['extensao'] === 'zip') {
        $mime_type = 'application/zip';
    }
    
    // Headers para download
    header('Content-Type: ' . $mime_type);
    header('Content-Disposition: attachment; filename="' . $file_info['nome_original'] . '"');
    header('Content-Length: ' . filesize($file_path));
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: no-cache');
    
    // Enviar arquivo
    readfile($file_path);
    exit;
    
} catch (Exception $e) {
    http_response_code(500);
    exit('Erro interno do servidor');
}
?>
