CREATE DATABASE IF NOT EXISTS Folha_Pagto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE Folha_Pagto;

CREATE TABLE IF NOT EXISTS tb_funcionarios (
  N_Registro INT AUTO_INCREMENT PRIMARY KEY,
  Nome_Funcionario VARCHAR(150) NOT NULL,
  data_admissao DATE NOT NULL,
  cargo VARCHAR(100) NOT NULL,
  qtde_salarios INT NOT NULL,
  salario_bruto DECIMAL(10,2) NOT NULL,
  inss DECIMAL(10,2) NOT NULL,
  salario_liquido DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
