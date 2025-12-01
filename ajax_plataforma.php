<?php
require_once 'config.php';
verificarPermissao('gerenciar', 'plataforma');

header('Content-Type: application/json');

$pdo = conectarDB();
$action = $_POST['action'] ?? $_GET['action'] ?? $_REQUEST['action'] ?? $_REQUEST['acao'] ?? '';

try {
    switch ($action) {
        case 'listar':
            $stmt = $pdo->prepare("SELECT * FROM plataforma ORDER BY nome ASC");
            $stmt->execute();
            $plataformas = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => $plataformas
            ]);
            break;
            
        case 'buscar':
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT * FROM plataforma WHERE id = ?");
            $stmt->execute([$id]);
            $plataforma = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($plataforma) {
                echo json_encode([
                    'success' => true,
                    'data' => $plataforma
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Plataforma não encontrada'
                ]);
            }
            break;
            
        case 'salvar':
            $id = $_POST['id'] ?? 0;
            $nome = trim($_POST['nome'] ?? '');
            $ativo = $_POST['ativo'] ?? 0;
            
            if (empty($nome)) {
                throw new Exception('Nome da plataforma é obrigatório');
            }
            
            if ($id > 0) {
                // Atualizar
                $stmt = $pdo->prepare("UPDATE plataforma SET nome = ?, ativo = ?, data_atualizacao = NOW() WHERE id = ?");
                $stmt->execute([$nome, $ativo, $id]);
                $message = 'Plataforma atualizada com sucesso!';
            } else {
                // Inserir
                $stmt = $pdo->prepare("INSERT INTO plataforma (nome, ativo) VALUES (?, ?)");
                $stmt->execute([$nome, $ativo]);
                $message = 'Plataforma cadastrada com sucesso!';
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
            
            // Verificar se a plataforma está sendo usada
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM teds WHERE plataforma COLLATE utf8mb4_unicode_ci = (SELECT nome FROM plataforma WHERE id = ?)");
            $stmt->execute([$id]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                throw new Exception('Não é possível excluir esta plataforma pois ela está sendo utilizada em TEDs');
            }
            
            $stmt = $pdo->prepare("DELETE FROM plataforma WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Plataforma excluída com sucesso!'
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
