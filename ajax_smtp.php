<?php
require_once "config.php";
require_once "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

// Verificar se está logado e é administrador
if (!isset($_SESSION["usuario_id"]) || $_SESSION["usuario_nivel"] !== "Administrador") {
    echo json_encode(['success' => false, 'message' => 'Acesso negado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'salvar_configuracao') {
    $host = trim($_POST['host'] ?? '');
    $port = intval($_POST['port'] ?? 587);
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $encryption = trim($_POST['encryption'] ?? 'tls');
    $from_email = trim($_POST['from_email'] ?? '');
    $from_name = trim($_POST['from_name'] ?? '');
    
    // Validações
    if (empty($host) || empty($username) || empty($from_email) || empty($from_name)) {
        echo json_encode(['success' => false, 'message' => 'Todos os campos obrigatórios devem ser preenchidos']);
        exit;
    }
    
    if (!filter_var($username, FILTER_VALIDATE_EMAIL) || !filter_var($from_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Emails inválidos']);
        exit;
    }
    
    if ($port < 1 || $port > 65535) {
        echo json_encode(['success' => false, 'message' => 'Porta inválida']);
        exit;
    }
    
    try {
        $pdo = conectarDB();
        
        // Desativar configurações anteriores
        $stmt = $pdo->prepare("UPDATE configuracoes_smtp SET ativo = 0");
        $stmt->execute();
        
        // Inserir nova configuração
        $stmt = $pdo->prepare("INSERT INTO configuracoes_smtp (host, port, username, password, encryption, from_email, from_name, ativo) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$host, $port, $username, $password, $encryption, $from_email, $from_name]);
        
        echo json_encode(['success' => true, 'message' => 'Configurações SMTP salvas com sucesso!']);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar configurações: ' . $e->getMessage()]);
    }
    
} elseif ($action === 'testar_smtp') {
    $host = trim($_POST['host'] ?? '');
    $port = intval($_POST['port'] ?? 587);
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $encryption = trim($_POST['encryption'] ?? 'tls');
    
    if (empty($host) || empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Host, usuário e senha são obrigatórios para o teste']);
        exit;
    }
    
    try {
        // Teste real SMTP usando PHPMailer
        $testResult = testarConexaoSmtpReal($host, $port, $username, $password, $encryption);
        
        if ($testResult['success']) {
            echo json_encode(['success' => true, 'message' => 'Conexão SMTP testada com sucesso! Configurações válidas.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Falha na conexão SMTP: ' . $testResult['message']]);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao testar conexão: ' . $e->getMessage()]);
    }
    
} elseif ($action === 'salvar_senha_aplicativo') {
    $senhaAplicativo = trim($_POST['senha_aplicativo'] ?? '');
    
    if (empty($senhaAplicativo)) {
        echo json_encode(['success' => false, 'message' => 'Senha de aplicativo é obrigatória']);
        exit;
    }
    
    try {
        // Salvar senha no arquivo
        $resultado = file_put_contents('senha_aplicativo_administrador_site_proad_gmail.txt', $senhaAplicativo);
        
        if ($resultado === false) {
            echo json_encode(['success' => false, 'message' => 'Erro ao salvar senha de aplicativo no arquivo']);
            exit;
        }
        
        // Atualizar configuração SMTP no banco
        $pdo = conectarDB();
        
        // Desativar configurações anteriores
        $stmt = $pdo->prepare("UPDATE configuracoes_smtp SET ativo = 0");
        $stmt->execute();
        
        // Inserir nova configuração com senha atualizada
        $stmt = $pdo->prepare("INSERT INTO configuracoes_smtp (host, port, username, password, encryption, from_email, from_name, ativo) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([
            'smtp.gmail.com',
            587,
            'jeferson.rodrigues@ifms.edu.br',
            $senhaAplicativo,
            'tls',
            'jeferson.rodrigues@ifms.edu.br',
            'SISPROAD - IFMS'
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Senha de aplicativo salva e configuração SMTP atualizada com sucesso!']);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao salvar configuração: ' . $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Ação inválida']);
}

function testarConexaoSmtpReal($host, $port, $username, $password, $encryption) {
    require_once "vendor/autoload.php";
    
    try {
        $mail = new PHPMailer(true);
        
        // Configurações do servidor SMTP
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->SMTPSecure = $encryption === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $port;
        $mail->Timeout = 30; // Timeout de 30 segundos
        
        // Configurações de debug (desabilitado para teste)
        $mail->SMTPDebug = 0;
        
        // Testar conexão
        $mail->smtpConnect();
        $mail->smtpClose();
        
        $logTeste = "=== TESTE SMTP REAL ===\n";
        $logTeste .= "Host: {$host}\n";
        $logTeste .= "Porta: {$port}\n";
        $logTeste .= "Usuário: {$username}\n";
        $logTeste .= "Criptografia: {$encryption}\n";
        $logTeste .= "Resultado: SUCESSO\n";
        $logTeste .= "Data: " . date('Y-m-d H:i:s') . "\n";
        $logTeste .= "========================\n\n";
        
        file_put_contents('testes_smtp.log', $logTeste, FILE_APPEND | LOCK_EX);
        
        return ['success' => true, 'message' => 'Conexão SMTP estabelecida com sucesso'];
        
    } catch (Exception $e) {
        $logTeste = "=== ERRO TESTE SMTP ===\n";
        $logTeste .= "Host: {$host}\n";
        $logTeste .= "Porta: {$port}\n";
        $logTeste .= "Usuário: {$username}\n";
        $logTeste .= "Criptografia: {$encryption}\n";
        $logTeste .= "Erro: " . $e->getMessage() . "\n";
        $logTeste .= "Data: " . date('Y-m-d H:i:s') . "\n";
        $logTeste .= "========================\n\n";
        
        file_put_contents('testes_smtp.log', $logTeste, FILE_APPEND | LOCK_EX);
        
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function testarConexaoSmtp($host, $port, $username, $password, $encryption) {
    // Função de fallback para compatibilidade
    return testarConexaoSmtpReal($host, $port, $username, $password, $encryption);
}
?>
