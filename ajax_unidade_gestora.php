<?php
require_once 'config.php';
verificarPermissao('gerenciar', 'unidade_gestora');

header('Content-Type: application/json');

$pdo = conectarDB();
$action = $_POST['action'] ?? $_GET['action'] ?? $_REQUEST['action'] ?? $_REQUEST['acao'] ?? '';

try {
    switch ($action) {
        case 'listar':
            $stmt = $pdo->prepare("SELECT * FROM unidade_gestora ORDER BY nome ASC");
            $stmt->execute();
            $unidades = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'data' => $unidades
            ]);
            break;
            
        case 'buscar':
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT * FROM unidade_gestora WHERE id = ?");
            $stmt->execute([$id]);
            $unidade = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($unidade) {
                echo json_encode([
                    'success' => true,
                    'data' => $unidade
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Unidade gestora não encontrada'
                ]);
            }
            break;
            
        case 'salvar':
            $id = $_POST['id'] ?? 0;
            $nome = trim($_POST['nome'] ?? '');
            $ativo = $_POST['ativo'] ?? 0;
            
            if (empty($nome)) {
                throw new Exception('Nome da unidade gestora é obrigatório');
            }
            
            if ($id > 0) {
                // Atualizar
                $stmt = $pdo->prepare("UPDATE unidade_gestora SET nome = ?, ativo = ?, data_atualizacao = NOW() WHERE id = ?");
                $stmt->execute([$nome, $ativo, $id]);
                $message = 'Unidade gestora atualizada com sucesso!';
            } else {
                // Inserir
                $stmt = $pdo->prepare("INSERT INTO unidade_gestora (nome, ativo) VALUES (?, ?)");
                $stmt->execute([$nome, $ativo]);
                $message = 'Unidade gestora cadastrada com sucesso!';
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
            
            // Verificar se a unidade gestora está sendo usada
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM teds WHERE concedente COLLATE utf8mb4_unicode_ci = (SELECT nome FROM unidade_gestora WHERE id = ?)");
            $stmt->execute([$id]);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                throw new Exception('Não é possível excluir esta unidade gestora pois ela está sendo utilizada em TEDs');
            }
            
            $stmt = $pdo->prepare("DELETE FROM unidade_gestora WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Unidade gestora excluída com sucesso!'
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
