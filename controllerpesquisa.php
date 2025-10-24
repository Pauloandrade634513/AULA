<?php
include_once 'Conexao.php';

header('Content-Type: application/json; charset=utf-8'); // <-- importante

$pesquisa = $_POST['pesquisa'] ?? '';

try {
    if (!empty($pesquisa)) {
        $sql = "SELECT * FROM cliente 
                WHERE nome_completo ILIKE :pesquisa 
                OR cpf ILIKE :pesquisa";
        $stmt = $conexao->prepare($sql);
        $valor = "%{$pesquisa}%";
        $stmt->bindParam(':pesquisa', $valor, PDO::PARAM_STR);
        $stmt->execute();
    } else {
        $sql = "SELECT * FROM cliente";
        $stmt = $conexao->prepare($sql);
        $stmt->execute();
    }

    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => true,
        'data' => $resultados
    ], JSON_UNESCAPED_UNICODE); // evita caracteres estranhos em acentos

} catch (PDOException $e) {
    echo json_encode([
        'status' => false,
        'msg' => 'Erro ao buscar registros: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}