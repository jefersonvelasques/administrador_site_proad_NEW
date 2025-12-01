<?php
require_once 'config.php';
verificarLogin();

header('Content-Type: application/json');

$pdo = conectarDB();
$action = $_POST['action'] ?? $_GET['action'] ?? $_REQUEST['action'] ?? $_REQUEST['acao'] ?? '';

try {
    switch ($action) {
        case 'listar':
            $stmt = $pdo->prepare("SELECT * FROM emitente ORDER BY nome ASC");
            $stmt->execute();
            $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => $itens
            ]);
            break;
            
        case 'buscar':
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT * FROM emitente WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($item) {
                echo json_encode([
                    'success' => true,
                    'data' => $item
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Emitente não encontrado'
                ]);
            }
            break;
            
        case 'salvar':
            $id = $_POST['id'] ?? 0;
            $nome = trim($_POST['nome'] ?? '');
            $ativo = $_POST['ativo'] ?? 0;
            
            if (empty($nome)) {
                throw new Exception('Nome é obrigatório');
            }
            
            if ($id > 0) {
                // Atualizar
                $stmt = $pdo->prepare("UPDATE emitente SET nome = ?, ativo = ?, data_atualizacao = NOW() WHERE id = ?");
                $stmt->execute([$nome, $ativo, $id]);
                $message = 'Emitente atualizado com sucesso!';
            } else {
                // Inserir
                $stmt = $pdo->prepare("INSERT INTO emitente (nome, ativo) VALUES (?, ?)");
                $stmt->execute([$nome, $ativo]);
                $message = 'Emitente cadastrado com sucesso!';
            }
            
            echo json_encode([
                'success' => true,
                'message' => $message
            ]);
            break;
            
        case 'excluir':
            $id = $_POST['id'] ?? 0;
            
            if ($id <= 0) {
                throw new Exception('ID inválido');
            }
            
            // Verificar se o item está sendo usado
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM com_oficial WHERE emitente COLLATE utf8mb4_unicode_ci = (SELECT nome FROM emitente WHERE id = ?)");
            $stmt->execute([$id]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                throw new Exception('Não é possível excluir este item pois ele está sendo utilizado');
            }
            
            $stmt = $pdo->prepare("DELETE FROM emitente WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Emitente excluído com sucesso!'
            ]);
            break;
            
        default:
            throw new Exception('Ação inválida');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>