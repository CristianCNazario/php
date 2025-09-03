<?php 
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";


$sql = "SELECT 
  e.id, 
  p.nome AS produto, 
  f.nome AS fornecedor,
  e.quantidade,
  e.observacao,
  e.nota_fiscal,
  e.data_movimentacao
FROM movimentacao_estoque e
JOIN produto p ON p.id = e.produto_id
JOIN fornecedor f ON f.id = e.fornecedor_id
ORDER BY e.data_movimentacao DESC";


$res = mysqli_query($conexao, $sql);


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Entradas</title>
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
  <h2 class="text-center mb-4">Entradas Registradas</h2>

    <div class="d-flex justify-content-between">
          <a href="../painel.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Painel Principal  
          </a>	
          <a href="entrada_estoque.php" class="btn btn-success mb-3">
            <i class="bi bi-folder-plus"></i> Nova Entrada
          </a>
     </div>

  <table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Produto</th>
      <th>Fornecedor</th>
      <th>Quantidade</th>
      <th>Observação</th>
      <th>Nota Fiscal</th>
      <th>Data</th>
    </tr>
  </thead>
  <tbody>
    <?php while($linha = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $linha['id'] ?></td>
        <td><?= $linha['produto'] ?></td>
        <td><?= $linha['fornecedor'] ?></td>
        <td><?= $linha['quantidade'] ?></td>
        <td><?= $linha['observacao'] ?></td>
        <td>
          <?php if ($linha['nota_fiscal']): ?>
            <a href="notas_fiscais/<?= $linha['nota_fiscal'] ?>" target="_blank">Ver PDF</a>
          <?php else: ?>
            Sem anexo
          <?php endif; ?>
        </td>
        <td><?= date('d/m/Y', strtotime($linha['data_movimentacao'])) ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</div>
</body>
</html>