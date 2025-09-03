<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";


$sql = "
  SELECT 
    p.id, p.nome,
    COALESCE(SUM(CASE WHEN m.tipo = 'entrada' THEN m.quantidade ELSE 0 END), 0) -
    COALESCE(SUM(CASE WHEN m.tipo = 'saida' THEN m.quantidade ELSE 0 END), 0) AS estoque_atual
  FROM produto p
  LEFT JOIN movimentacao_estoque m ON p.id = m.produto_id
  GROUP BY p.id, p.nome
  ORDER BY p.nome
";

$res = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Estoque Atual</title>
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
    <h2 class="text-center mb-4">Estoque Atual</h2>
     
    <div class="d-flex justify-content-between">
          <a href="../painel.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Painel Principal  
          </a>	
          <a href="entrada_estoque.php" class="btn btn-success mb-3">
            <i class="bi bi-folder-plus"></i> Nova Entrada
          </a>
     </div>

    <table class="table table-bordered bg-white">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Produto</th>
          <th>Estoque Atual</th>
        </tr>
      </thead>
      <tbody>
        <?php while($linha = mysqli_fetch_assoc($res)) { ?>
          <tr>
            <td><?= $linha['id'] ?></td>
            <td><?= $linha['nome'] ?></td>
            <td><?= $linha['estoque_atual'] ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>