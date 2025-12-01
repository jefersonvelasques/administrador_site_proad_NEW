<?php
// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_PORT', '3308');
define('DB_NAME', 'projeto_novo');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configurações da aplicação
define('SITE_URL', 'http://localhost/administrador_site_proad');
define('SITE_NAME', 'SISPROAD - Módulo Consulta Pública da PROAD');

// Iniciar sessão se não estiver iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Função para conectar ao banco de dados
function conectarDB() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
}

// Função para verificar se usuário está logado
function verificarLogin() {
    if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
        header('Location: login.php');
        exit();
    }
}

// Função para fazer logout
function logout() {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Função para verificar permissões por perfil
function verificarPermissao($operacao = 'visualizar', $modulo = 'ted') {
    if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
        header('Location: login.php');
        exit();
    }
    
    $nivel = $_SESSION['usuario_nivel'] ?? '';
    
    // Administrador tem acesso total
    if ($nivel === 'Administrador') {
        return true;
    }
    
    // Verificar permissões específicas por perfil
    switch ($nivel) {
        case 'Apoio TED':
            // Apoio TED tem acesso completo aos TEDs e cadastros relacionados
            if (in_array($modulo, ['ted', 'ted_recebidos', 'ted_concedidos', 'executante', 'coordenacao', 'situacao', 'tipo_aplicacao', 'plataforma', 'unidade_gestora'])) {
                // Verificar operações específicas para TEDs concedidos
                if ($modulo === 'ted_concedidos') {
                    // Apoio TED pode visualizar, editar e excluir TEDs concedidos
                    if (in_array($operacao, ['visualizar', 'editar', 'excluir', 'cadastrar'])) {
                        return true;
                    }
                } else {
                    // Para outros módulos, permitir todas as operações
                    return true;
                }
            }
            break;
            
        case 'Apoio Comunicação':
            // Apoio Comunicação tem acesso apenas à comunicação oficial
            if (in_array($modulo, ['comunicacao', 'tipo_comunicacao', 'emitente'])) {
                return true;
            }
            break;
            
        case 'Apoio Conformidade':
            // Apoio Conformidade tem acesso apenas aos registros
            if (in_array($modulo, ['registro_gestao', 'registro_contabil'])) {
                return true;
            }
            break;
    }
    
    // Se chegou até aqui, não tem permissão
    http_response_code(403);
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        // Requisição AJAX
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Acesso negado. Você não tem permissão para esta operação.']);
    } else {
        // Requisição normal
        echo '<div class="alert alert-danger">Acesso negado. Você não tem permissão para esta operação.</div>';
    }
    exit();
}
?>
