<?php
require_once 'Conexao.php';

$nome_completo = $_POST['nome_completo'];
$cpf = $_POST['cpf'];

$sql = "insert into cliente (nome_completo, cpf) values ('{$nome_completo}', '{$cpf}');";
$result = $conexao->exec($sql);
if ($result) {
    $response = [
        'msg' => 'Cadastro realizado com sucesso!',
        'status' => true
    ];
    echo json_encode($response);
    die;
}
$response = [
    'msg' => 'Restrição: não possivel realizar o cadastro, tente novamente mais tarde!',
    'status' => false
];
echo json_encode($response);
