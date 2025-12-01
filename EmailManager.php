<?php
require_once "config.php";
require_once "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailManager {
    
    public static function enviarEmailRecuperacao($email, $nome, $token) {
        // Buscar configurações SMTP do banco de dados
        $configSmtp = self::obterConfiguracaoSmtp();
        
        if (!$configSmtp) {
            // Fallback para simulação se não houver configuração
            return self::simularEnvioEmail($email, $nome, $token);
        }
        
        // Usar PHPMailer para envio real de e-mails
        return self::enviarEmailReal($email, $nome, $token, $configSmtp);
    }
    
    private static function obterConfiguracaoSmtp() {
        try {
            $pdo = conectarDB();
            $stmt = $pdo->prepare("SELECT * FROM configuracoes_smtp WHERE ativo = 1 ORDER BY id DESC LIMIT 1");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }
    
    private static function enviarEmailReal($email, $nome, $token, $configSmtp) {
        try {
            $mail = new PHPMailer(true);
            
            // Configurações do servidor SMTP
            $mail->isSMTP();
            $mail->Host = $configSmtp['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $configSmtp['username'];
            $mail->Password = $configSmtp['password'];
            $mail->SMTPSecure = $configSmtp['encryption'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $configSmtp['port'];
            $mail->CharSet = 'UTF-8';
            
            // Configurações do remetente
            $mail->setFrom($configSmtp['from_email'], $configSmtp['from_name']);
            $mail->addAddress($email, $nome);
            
            // Configurações do e-mail
            $mail->isHTML(true);
            $mail->Subject = "Recuperação de Senha - SISPROAD";
            
            $link = SITE_URL . "/recuperar_senha.php?token=" . $token;
            
            $mail->Body = self::gerarCorpoEmail($nome, $link);
            
            // Enviar e-mail
            $resultado = $mail->send();
            
            // Log do envio
            self::logarEnvioEmail($email, $nome, $token, $configSmtp, $resultado);
            
            return $resultado;
            
        } catch (Exception $e) {
            // Log do erro
            self::logarErroEmail($email, $nome, $token, $configSmtp, $e->getMessage());
            return false;
        }
    }
    
    private static function gerarCorpoEmail($nome, $link) {
        return "
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Recuperação de Senha</title>
        </head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;'>
                    <h1 style='margin: 0; font-size: 24px;'>SISPROAD</h1>
                    <p style='margin: 10px 0 0 0; opacity: 0.9;'>Sistema de Administração</p>
                </div>
                
                <div style='background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;'>
                    <h2 style='color: #667eea; margin-top: 0;'>Recuperação de Senha</h2>
                    
                    <p>Olá <strong>{$nome}</strong>,</p>
                    
                    <p>Você solicitou a recuperação de senha para sua conta no SISPROAD.</p>
                    
                    <p>Para definir uma nova senha, clique no botão abaixo:</p>
                    
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='{$link}' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold; display: inline-block;'>
                            Definir Nova Senha
                        </a>
                    </div>
                    
                    <p style='font-size: 14px; color: #666;'>
                        <strong>Importante:</strong><br>
                        • Este link é válido por 1 hora<br>
                        • Se você não solicitou esta recuperação, ignore este email<br>
                        • Por segurança, não compartilhe este link com ninguém
                    </p>
                    
                    <hr style='border: none; border-top: 1px solid #ddd; margin: 30px 0;'>
                    
                    <p style='font-size: 12px; color: #999; text-align: center;'>
                        Se o botão não funcionar, copie e cole este link no seu navegador:<br>
                        <a href='{$link}' style='color: #667eea; word-break: break-all;'>{$link}</a>
                    </p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    private static function logarEnvioEmail($email, $nome, $token, $configSmtp, $resultado) {
        $logEmail = "=== EMAIL DE RECUPERAÇÃO REAL ===\n";
        $logEmail .= "Para: {$email}\n";
        $logEmail .= "Nome: {$nome}\n";
        $logEmail .= "Token: {$token}\n";
        $logEmail .= "Resultado: " . ($resultado ? "ENVIADO COM SUCESSO" : "FALHA NO ENVIO") . "\n";
        $logEmail .= "SMTP Configurado:\n";
        $logEmail .= "- Host: {$configSmtp['host']}\n";
        $logEmail .= "- Porta: {$configSmtp['port']}\n";
        $logEmail .= "- Usuário: {$configSmtp['username']}\n";
        $logEmail .= "- Criptografia: {$configSmtp['encryption']}\n";
        $logEmail .= "- Remetente: {$configSmtp['from_name']} <{$configSmtp['from_email']}>\n";
        $logEmail .= "Data: " . date('Y-m-d H:i:s') . "\n";
        $logEmail .= "========================\n\n";
        
        file_put_contents('emails_enviados.log', $logEmail, FILE_APPEND | LOCK_EX);
    }
    
    private static function logarErroEmail($email, $nome, $token, $configSmtp, $erro) {
        $logEmail = "=== ERRO NO ENVIO DE EMAIL ===\n";
        $logEmail .= "Para: {$email}\n";
        $logEmail .= "Nome: {$nome}\n";
        $logEmail .= "Token: {$token}\n";
        $logEmail .= "Erro: {$erro}\n";
        $logEmail .= "SMTP Configurado:\n";
        $logEmail .= "- Host: {$configSmtp['host']}\n";
        $logEmail .= "- Porta: {$configSmtp['port']}\n";
        $logEmail .= "- Usuário: {$configSmtp['username']}\n";
        $logEmail .= "- Criptografia: {$configSmtp['encryption']}\n";
        $logEmail .= "- Remetente: {$configSmtp['from_name']} <{$configSmtp['from_email']}>\n";
        $logEmail .= "Data: " . date('Y-m-d H:i:s') . "\n";
        $logEmail .= "========================\n\n";
        
        file_put_contents('emails_enviados.log', $logEmail, FILE_APPEND | LOCK_EX);
    }
    
    private static function simularEnvioEmail($email, $nome, $token, $configSmtp = null) {
        
        $assunto = "Recuperação de Senha - SISPROAD";
        $link = "http://localhost/administrador_site_proad/recuperar_senha.php?token=" . $token;
        
        $mensagem = "
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Recuperação de Senha</title>
        </head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;'>
                    <h1 style='margin: 0; font-size: 24px;'>SISPROAD</h1>
                    <p style='margin: 10px 0 0 0; opacity: 0.9;'>Sistema de Administração</p>
                </div>
                
                <div style='background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;'>
                    <h2 style='color: #667eea; margin-top: 0;'>Recuperação de Senha</h2>
                    
                    <p>Olá <strong>{$nome}</strong>,</p>
                    
                    <p>Você solicitou a recuperação de senha para sua conta no SISPROAD.</p>
                    
                    <p>Para definir uma nova senha, clique no botão abaixo:</p>
                    
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='{$link}' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold; display: inline-block;'>
                            Definir Nova Senha
                        </a>
                    </div>
                    
                    <p style='font-size: 14px; color: #666;'>
                        <strong>Importante:</strong><br>
                        • Este link é válido por 1 hora<br>
                        • Se você não solicitou esta recuperação, ignore este email<br>
                        • Por segurança, não compartilhe este link com ninguém
                    </p>
                    
                    <hr style='border: none; border-top: 1px solid #ddd; margin: 30px 0;'>
                    
                    <p style='font-size: 12px; color: #999; text-align: center;'>
                        Se o botão não funcionar, copie e cole este link no seu navegador:<br>
                        <a href='{$link}' style='color: #667eea; word-break: break-all;'>{$link}</a>
                    </p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Simular envio de email (em produção, usar PHPMailer ou similar)
        $logEmail = "=== EMAIL DE RECUPERAÇÃO ===\n";
        $logEmail .= "Para: {$email}\n";
        $logEmail .= "Assunto: {$assunto}\n";
        $logEmail .= "Token: {$token}\n";
        $logEmail .= "Link: {$link}\n";
        
        if ($configSmtp) {
            $logEmail .= "SMTP Configurado:\n";
            $logEmail .= "- Host: {$configSmtp['host']}\n";
            $logEmail .= "- Porta: {$configSmtp['port']}\n";
            $logEmail .= "- Usuário: {$configSmtp['username']}\n";
            $logEmail .= "- Criptografia: {$configSmtp['encryption']}\n";
            $logEmail .= "- Remetente: {$configSmtp['from_name']} <{$configSmtp['from_email']}>\n";
        } else {
            $logEmail .= "SMTP: Configuração não encontrada (modo simulação)\n";
        }
        
        $logEmail .= "Data: " . date('Y-m-d H:i:s') . "\n";
        $logEmail .= "========================\n\n";
        
        // Salvar em arquivo para demonstração
        file_put_contents('emails_enviados.log', $logEmail, FILE_APPEND | LOCK_EX);
        
        return true;
    }
    
    public static function verificarEmailEnviado($email) {
        // Verificar se existe log do email enviado
        $logContent = file_get_contents('emails_enviados.log');
        return strpos($logContent, "Para: {$email}") !== false;
    }
}
?>
