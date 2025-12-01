<?php
require_once 'config.php';
verificarPermissao('gerenciar', 'tipo_aplicacao');

header('Content-Type: application/json');

$pdo = conectarDB();
$action = $_POST['action'] ?? $_GET['action'] ?? $_REQUEST['action'] ?? $_REQUEST['acao'] ?? '';

try {
    switch ($action) {
        case 'listar':
            $stmt = $pdo->prepare("SELECT * FROM tipo_aplicacao ORDER BY nome ASC");
            $stmt->execute();
            $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => $itens
            ]);
            break;
            
        case 'buscar':
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT * FROM tipo_aplicacao WHERE id = ?");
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
                    'message' => 'Tipo aplicacao não encontrado'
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
                $stmt = $pdo->prepare("UPDATE tipo_aplicacao SET nome = ?, ativo = ?, data_atualizacao = NOW() WHERE id = ?");
                $stmt->execute([$nome, $ativo, $id]);
                $message = 'Tipo aplicacao atualizado com sucesso!';
            } else {
                // Inserir
                $stmt = $pdo->prepare("INSERT INTO tipo_aplicacao (nome, ativo) VALUES (?, ?)");
                $stmt->execute([$nome, $ativo]);
                $message = 'Tipo aplicacao cadastrado com sucesso!';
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
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM teds WHERE tipo_aplicacao COLLATE utf8mb4_unicode_ci = (SELECT nome FROM tipo_aplicacao WHERE id = ?)");
            $stmt->execute([$id]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                throw new Exception('Não é possível excluir este item pois ele está sendo utilizado');
            }
            
            $stmt = $pdo->prepare("DELETE FROM tipo_aplicacao WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Tipo aplicacao excluído com sucesso!'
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