<?php

include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";
include __DIR__ ."/../Cadastro_Usuario/verifica_permissao.php";

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel Principal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  
 <style>
    body {
      background-color:rgb(160, 177, 187);
    }
  </style>


</head>
<body>
<div class="container mt-5 text-center">

<h1>Bem-vindo, <?= $_SESSION['usuario'] ?>!</h1>
  <p class="lead">Escolha uma das opções de Relatório abaixo:</p>


<a href="relatorio_vendas.php" class="btn btn-dark">Relatório de Vendas</a>

<a href="relatorio_clientes.php" class="btn btn-dark">Relatório de Clientes</a>

<a href="relatorio_produtos.php" class="btn btn-dark">Produtos Mais Vendidos</a>

<a href="../painel.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Painel Principal</a>

</div>
</body>
</html>