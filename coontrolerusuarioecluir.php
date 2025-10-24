<?php
require_once 'Conexaouser.php';

$id = $_POST['id'] ?? null;
if (!$id) {
    echo json_encode(['status'=>false, 'msg'=>'ID não informado']);
    exit;
}

try {
    $stmt = $conexao->prepare("DELETE FROM usuario WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    echo json_encode(['status'=>true, 'msg'=>'Usuário excluído com sucesso!']);
} catch (PDOException $e) {
    echo json_encode(['status'=>false, 'msg'=>$e->getMessage()]);
}