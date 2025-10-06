<?php
// home_funcionarios.php - formulário de cadastro
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cadastro de Funcionários</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>CADASTRO DE FUNCIONÁRIOS</h1>
      <nav>
        <a href="listagem.php">Visualizar demonstrativos</a>
      </nav>
    </header>

    <main class="card" role="main">
      <h3>Dados do Funcionário</h3>
      <form action="gravar.php" method="post" novalidate>
        <div class="field">
          <label for="N_Registro">Nº Registro</label>
          <input id="N_Registro" name="N_Registro" type="number" required>
        </div>

        <div class="field">
          <label for="Nome_Funcionario">Nome do Funcionário</label>
          <input id="Nome_Funcionario" name="Nome_Funcionario" type="text" required>
        </div>

        <div class="field">
          <label for="data_admissao">Data de Admissão</label>
          <input id="data_admissao" name="data_admissao" type="date" required>
        </div>

        <div class="field">
          <label for="cargo">Cargo</label>
          <select id="cargo" name="cargo" required>
            <option value="">-- selecione --</option>
            <option>Auxiliar</option>
            <option>Operador</option>
            <option>Analista</option>
            <option>Coordenador</option>
            <option>Gerente</option>
          </select>
        </div>

        <div class="field">
          <label for="qtde_salarios">Qtde de Salários Mínimos</label>
          <input id="qtde_salarios" name="qtde_salarios" type="number" min="0" required>
        </div>

        <div class="field">
          <label for="salario_bruto">Salário Bruto (R$)</label>
          <input id="salario_bruto" name="salario_bruto" type="number" step="0.01" required>
        </div>

        <div class="field full">
          <p class="note">Observação: Salário mínimo de referência: R$ 1.412,00. INSS: 11% se salário bruto &gt; R$ 1.550,00; caso contrário isento.</p>
        </div>

        <div class="actions">
          <button type="reset" class="btn-secondary">Limpar</button>
          <button type="submit" class="btn-primary">Cadastrar</button>
        </div>
      </form>
    </main>
  </div>
</body>
</html>
