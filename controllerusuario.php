<?php
require_once 'Conexaouser.php';

$nome = $_POST['nome_completo'] ?? '';
$cpf = $_POST['cpf'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if (empty($nome)) {
  echo json_encode(['status' => false, 'msg' => 'Nome é obrigatório']);
  exit;
}

try {
  $sql = "INSERT INTO usuario (nome_completo, cpf, email, senha)
          VALUES (:nome, :cpf, :email, :senha)";
  $stmt = $conexao->prepare($sql);
  $stmt->bindValue(':nome', $nome);
  $stmt->bindValue(':cpf', $cpf);
  $stmt->bindValue(':email', $email);
  $stmt->bindValue(':senha', password_hash($senha, PASSWORD_DEFAULT));
  $stmt->execute();

  echo json_encode(['status' => true, 'msg' => 'Usuário cadastrado com sucesso!']);
} catch (PDOException $e) {
  echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}