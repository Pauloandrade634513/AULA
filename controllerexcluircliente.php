<?php

require_once 'Conexao.php';

$id = $_POST['id_cliente'];

$sql = "delete from cliente where id = {$id};";
$result = $conexao->exec($sql);
if (!$result) {
    echo json_encode(['msg' => 'Erro ao excluir o registro, tente novamente mais tarde!', 'status' => false]);
    die;
}
echo json_encode(['msg' => 'Registro excluído com sucesso!', 'status' => true, 'id' => $id]);
