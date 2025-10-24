<?php
require_once 'Conexao.php';

if (isset($_POST['id_cliente'])) {
    $id = $_POST['id_cliente'];

    // Valida se o ID é numérico
    if (!is_numeric($id)) {
        echo json_encode(['status' => false, 'msg' => 'ID inválido.']);
        exit;
    }

    try {
        // Usa prepared statement para evitar SQL Injection
        $sql = "DELETE FROM cliente WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(['status' => true, 'msg' => 'Registro excluído com sucesso!', 'id' => $id]);
        } else {
            echo json_encode(['status' => false, 'msg' => 'Não foi possível excluir o registro.', 'id' => 0]);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => false, 'msg' => 'Erro no banco de dados: ' . $e->getMessage(), 'id' => 0]);
    }
} else {
    echo json_encode(['status' => false, 'msg' => 'Parâmetro id_cliente não informado.', 'id' => 0]);
}
