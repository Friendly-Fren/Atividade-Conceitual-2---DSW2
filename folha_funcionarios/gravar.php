<?php
// gravar.php - grava registro with calculation of INSS and net salary
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: home_funcionarios.php');
  exit;
}

function input($key){
  return isset($_POST[$key]) ? trim($_POST[$key]) : null;
}

$n_reg = input('N_Registro');
$nome = input('Nome_Funcionario');
$data_adm = input('data_admissao');
$cargo = input('cargo');
$qtde = input('qtde_salarios');
$sal_bruto = input('salario_bruto');

$required = [
  'N_Registro'=>$n_reg,
  'Nome_Funcionario'=>$nome,
  'data_admissao'=>$data_adm,
  'cargo'=>$cargo,
  'qtde_salarios'=>$qtde,
  'salario_bruto'=>$sal_bruto
];

foreach($required as $k=>$v){
  if ($v === null || $v === '') {
    die("Campo {$k} é obrigatório. <a href='home_funcionarios.php'>Voltar</a>");
  }
}

// Cálculo do INSS: 11% se salario_bruto > 1550.00
$inss = 0.00;
if (floatval($sal_bruto) > 1550.00) {
  $inss = round(floatval($sal_bruto) * 0.11, 2);
}

$salario_liquido = round(floatval($sal_bruto) - $inss, 2);

// Inserção com prepared statement
$sql = "INSERT INTO tb_funcionarios (N_Registro, Nome_Funcionario, data_admissao, cargo, qtde_salarios, salario_bruto, inss, salario_liquido)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conexao->prepare($sql);
if (!$stmt) {
  die('Erro na preparação: ' . $conexao->error);
}

// bind types: i = int, s = string, d = double
$stmt->bind_param('isssddd', $n_reg, $nome, $data_adm, $cargo, $qtde, $sal_bruto, $inss, $salario_liquido);

if ($stmt->execute()) {
  echo "<!doctype html><html lang='pt-br'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Sucesso</title>";
  echo "<link rel='stylesheet' href='estilo.css'></head><body><div class='container'><div class='card'><h2>Cadastro efetuado com sucesso!</h2>";
  echo "<p>Nº Registro: " . htmlspecialchars($n_reg) . "</p>";
  echo "<p>INSS descontado: R$ " . number_format($inss,2,',','.') . "</p>";
  echo "<p>Salário líquido: R$ " . number_format($salario_liquido,2,',','.') . "</p>";
  echo "<p><a href='listagem.php'>Ver lista</a> | <a href='home_funcionarios.php'>Novo cadastro</a></p>";
  echo "</div></div></body></html>";
} else {
  echo 'Erro ao gravar: ' . htmlspecialchars($stmt->error);
}

$stmt->close();
$conexao->close();
?>