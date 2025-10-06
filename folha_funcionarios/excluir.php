<?php
// excluir.php - exclui registro by N_Registro
include 'conexao.php';

if (!isset($_GET['N_Registro'])) {
  header('Location: listagem.php');
  exit;
}

$n = $_GET['N_Registro'];

$stmt = $conexao->prepare('DELETE FROM tb_funcionarios WHERE N_Registro = ?');
if (!$stmt) {
  die('Erro na preparação: ' . $conexao->error);
}

$stmt->bind_param('i', $n);
if ($stmt->execute()) {
  header('Location: listagem.php');
  exit;
} else {
  echo 'Erro ao excluir: ' . htmlspecialchars($stmt->error);
}

$stmt->close();
$conexao->close();
?>