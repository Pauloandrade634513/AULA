<?php
require_once 'Conexaouser.php';

$q = $_GET['q'] ?? '';
$field = $_GET['field'] ?? 'nome_completo';
$permitidos = ['nome_completo', 'cpf', 'email'];

if (!in_array($field, $permitidos)) $field = 'nome_completo';

try {
  if ($q !== '') {
    $sql = "SELECT id, nome_completo, cpf, email, created_at
            FROM usuario
            WHERE $field ILIKE :q
            ORDER BY id DESC";
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':q', "%$q%");
  } else {
    $sql = "SELECT id, nome_completo, cpf, email, created_at
            FROM usuario
            ORDER BY id DESC";
    $stmt = $conexao->prepare($sql);
  }

  $stmt->execute();
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($rows);
} catch (PDOException $e) {
  echo json_encode(['erro' => $e->getMessage()]);
}
