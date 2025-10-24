<?php
$usuario = "senac";
$senha = "senac";
$porta = "5432";
$host = "localhost";
$banco = "usuario";

$dsn = "pgsql:host=$host;port=$porta;dbname=$banco";

try {
    $conexao = new PDO($dsn, $usuario, $senha);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}