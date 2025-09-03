<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$sql = "SELECT * FROM produto ORDER BY id DESC";
$res = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Produtos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

 <style>
    body {
      background-color:rgb(160, 177, 187);
    }
  </style>
</head>

<div class="container mt-5">
  <h2 class="text-center mb-4">Produtos Cadastrados</h2>

    <div class="d-flex justify-content-between">
          <a href="../painel.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Painel Principal  
          </a>	
          <a href="cadastro_produto.php" class="btn btn-success mb-3">
            <i class="bi bi-box"viewBox="0 0 16 16"></i> Novo Produto
          </a>
     </div>

      

  <table class="table table-bordered table-hover bg-white">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Categoria</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($linha = mysqli_fetch_assoc($res)) { ?>
        <tr>
          <td><?= $linha['id'] ?></td>
          <td><?= $linha['nome'] ?></td>
          <td>R$ <?= number_format($linha['preco'], 2, ',', '.') ?></td>
          <td><?= $linha['categoria'] ?></td>
          <td>
            <a href="editar_produto.php?id=<?= $linha['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
            <a href="excluir_produto.php?id=<?= $linha['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Tem certeza que deseja excluir este produto?')">Excluir</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>