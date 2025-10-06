<?php
// listagem.php - lista registros with option to delete
include 'conexao.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Listagem de Funcionários</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>LISTAGEM DE FUNCIONÁRIOS</h1>
      <nav><a href="home_funcionarios.php">Novo Cadastro</a></nav>
    </header>

    <main class="card">
      <h3>Funcionários cadastrados</h3>
      <?php
      $res = $conexao->query('SELECT * FROM tb_funcionarios ORDER BY N_Registro ASC');
      if ($res && $res->num_rows > 0) {
        echo '<table><thead><tr><th>N Registro</th><th>Nome</th><th>Cargo</th><th>Salário Bruto</th><th>INSS</th><th>Salário Líquido</th><th>Ações</th></tr></thead><tbody>';
        while($row = $res->fetch_assoc()){
          echo '<tr>';
          echo '<td>' . htmlspecialchars($row['N_Registro']) . '</td>';
          echo '<td>' . htmlspecialchars($row['Nome_Funcionario']) . '</td>';
          echo '<td>' . htmlspecialchars($row['cargo']) . '</td>';
          echo '<td>R$ ' . number_format($row['salario_bruto'],2,',','.') . '</td>';
          echo '<td>R$ ' . number_format($row['inss'],2,',','.') . '</td>';
          echo '<td>R$ ' . number_format($row['salario_liquido'],2,',','.') . '</td>';
          echo '<td><a class="action view" href="gravar.php?view=' . urlencode($row['N_Registro']) . '">Ver</a> ';
          echo '<a class="action delete" href="excluir.php?N_Registro=' . urlencode($row['N_Registro']) . '" onclick="return confirm(\'Deseja realmente excluir este registro?\')">Excluir</a></td>';
          echo '</tr>';
        }
        echo '</tbody></table>';
      } else {
        echo '<p>Nenhum funcionário cadastrado.</p>';
      }
      ?>
    </main>
  </div>
</body>
</html>
