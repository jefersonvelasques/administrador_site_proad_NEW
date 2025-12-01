<?php
require_once 'config.php';

// Verificar se está logado
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit;
}

// Verificar se é administrador
if ($_SESSION['usuario_nivel'] !== 'Administrador') {
    echo json_encode(['success' => false, 'message' => 'Acesso negado']);
    exit;
}

try {
    $pdo = conectarDB();
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'cadastrar':
            $nome = trim($_POST['nome']);
            $email = trim($_POST['email']);
            $senha = $_POST['senha'];
            $nivel = $_POST['nivel'];

            // Validações
            if (empty($nome) || empty($email) || empty($senha) || empty($nivel)) {
                echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios']);
                exit;
            }

            if (strlen($senha) < 6) {
                echo json_encode(['success' => false, 'message' => 'A senha deve ter pelo menos 6 caracteres']);
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'message' => 'Email inválido']);
                exit;
            }

            // Verificar se email já existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Este email já está em uso']);
                exit;
            }

            // Criptografar senha
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            // Inserir usuário
            $stmt = $pdo->prepare("
                INSERT INTO usuarios (nome, email, senha, nivel, primeiro_login, ativo) 
                VALUES (?, ?, ?, ?, 1, 1)
            ");
            $stmt->execute([$nome, $email, $senhaHash, $nivel]);

            echo json_encode(['success' => true, 'message' => 'Usuário criado com sucesso']);

            break;

        case 'editar':
            $id = $_POST['id'];
            $nome = trim($_POST['nome']);
            $email = trim($_POST['email']);
            $senha = $_POST['senha'];
            $nivel = $_POST['nivel'];
            $ativo = $_POST['ativo'];

            // Validações
            if (empty($nome) || empty($email) || empty($nivel)) {
                echo json_encode(['success' => false, 'message' => 'Campos obrigatórios não preenchidos']);
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'message' => 'Email inválido']);
                exit;
            }

            // Verificar se email já existe em outro usuário
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Este email já está em uso']);
                exit;
            }

            // Preparar query de atualização
            if (!empty($senha)) {
                if (strlen($senha) < 6) {
                    echo json_encode(['success' => false, 'message' => 'A senha deve ter pelo menos 6 caracteres']);
                    exit;
                }
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    UPDATE usuarios 
                    SET nome = ?, email = ?, senha = ?, nivel = ?, ativo = ? 
                    WHERE id = ?
                ");
                $stmt->execute([$nome, $email, $senhaHash, $nivel, $ativo, $id]);
            } else {
                $stmt = $pdo->prepare("
                    UPDATE usuarios 
                    SET nome = ?, email = ?, nivel = ?, ativo = ? 
                    WHERE id = ?
                ");
                $stmt->execute([$nome, $email, $nivel, $ativo, $id]);
            }

            echo json_encode(['success' => true, 'message' => 'Usuário atualizado com sucesso']);

            break;

        case 'excluir':
            $id = $_POST['id'];

            // Não permitir excluir o próprio usuário
            if ($id == $_SESSION['usuario_id']) {
                echo json_encode(['success' => false, 'message' => 'Você não pode excluir seu próprio usuário']);
                exit;
            }

            // Verificar se é o último administrador
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM usuarios WHERE nivel = 'Administrador' AND ativo = 1");
            $stmt->execute();
            $result = $stmt->fetch();
            
            if ($result['total'] <= 1) {
                $stmt = $pdo->prepare("SELECT nivel FROM usuarios WHERE id = ?");
                $stmt->execute([$id]);
                $usuario = $stmt->fetch();
                
                if ($usuario && $usuario['nivel'] == 'Administrador') {
                    echo json_encode(['success' => false, 'message' => 'Não é possível excluir o último administrador']);
                    exit;
                }
            }

            // Excluir usuário
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(['success' => true, 'message' => 'Usuário excluído com sucesso']);

            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Ação inválida']);
            break;
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}
?>
