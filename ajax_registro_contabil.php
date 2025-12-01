<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

try {
    verificarLogin();
    $pdo = conectarDB();
    
    $action = $_POST['action'] ?? 'cadastrar';
    
    switch ($action) {
        case 'cadastrar':
            $nomeResponsavel = trim($_POST['nome_responsavel'] ?? '');
            $nomeSubstituto = trim($_POST['nome_substituto'] ?? '');
            $unidade = intval($_POST['unidade'] ?? 0);
            
            if (empty($nomeResponsavel) || empty($nomeSubstituto) || empty($unidade)) {
                throw new Exception('Todos os campos são obrigatórios');
            }
            
            $stmt = $pdo->prepare("INSERT INTO registro_contabil (nome_responsavel, nome_substituto, unidade) VALUES (?, ?, ?)");
            $stmt->execute([$nomeResponsavel, $nomeSubstituto, $unidade]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Registro cadastrado com sucesso!'
            ], JSON_UNESCAPED_UNICODE);
            break;
            
        case 'editar':
            $id = intval($_POST['id'] ?? 0);
            $nomeResponsavel = trim($_POST['nome_responsavel'] ?? '');
            $nomeSubstituto = trim($_POST['nome_substituto'] ?? '');
            $unidade = intval($_POST['unidade'] ?? 0);
            
            if (empty($id) || empty($nomeResponsavel) || empty($nomeSubstituto) || empty($unidade)) {
                throw new Exception('Todos os campos são obrigatórios');
            }
            
            $stmt = $pdo->prepare("UPDATE registro_contabil SET nome_responsavel = ?, nome_substituto = ?, unidade = ? WHERE id = ?");
            $stmt->execute([$nomeResponsavel, $nomeSubstituto, $unidade, $id]);
            
            if ($stmt->rowCount() == 0) {
                throw new Exception('Registro não encontrado');
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Registro atualizado com sucesso!'
            ], JSON_UNESCAPED_UNICODE);
            break;
            
        case 'excluir':
            $id = intval($_POST['id'] ?? 0);
            
            if (empty($id)) {
                throw new Exception('ID do registro é obrigatório');
            }
            
            $stmt = $pdo->prepare("DELETE FROM registro_contabil WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() == 0) {
                throw new Exception('Registro não encontrado');
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Registro excluído com sucesso!'
            ], JSON_UNESCAPED_UNICODE);
            break;
            
        default:
            throw new Exception('Ação inválida');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
