<?php
require_once 'Conexao.php';

if (isset($_POST['id_cliente'])) {
    $id = $_POST['id_cliente'];

    // Verifica se o ID é um número válido
    if (!is_numeric($id)) {
        echo json_encode([
            'status' => false,
            'msg' => 'ID inválido.'
        ]);
        exit;
    }

    try {
        // Usa prepared statement para evitar SQL Injection
        $sql = "SELECT id, nome_completo, cpf 
                FROM cliente 
                WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cliente) {
            echo json_encode([
                'status' => true,
                'data' => $cliente
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'msg' => 'Cliente não encontrado.'
            ]);
        }

    } catch (PDOException $e) {
        echo json_encode([
            'status' => false,
            'msg' => 'Erro ao consultar cliente: ' . $e->getMessage()
        ]);
    }

} else {
    echo json_encode([
        'status' => false,
        'msg' => 'Parâmetro id_cliente não informado.'
    ]);
}