<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Relatórios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 <style>
    body {
      background-color:rgb(160, 177, 187);
    }
  </style>

</head>

  <div class="container"> 
<h2 class="mb-4 mt-5 text-center">Produtos Mais Vendidos</h2>

    <div class="d-flex justify-content-between">
      <a href="painel_relatorio.php" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Voltar  
      </a>	
    </div>


    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Total Vendido</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $res_prod = mysqli_query($conexao, "SELECT p.id, p.nome, SUM(iv.quantidade) as total_vendido
                                            FROM produto p
                                            JOIN item_venda iv ON p.id = iv.produto_id
                                            GROUP BY p.id, p.nome
                                            ORDER BY total_vendido DESC");
        while ($produto = mysqli_fetch_assoc($res_prod)) {
        ?>
          <tr>
            <td><?= $produto['id'] ?></td>
            <td><?= $produto['nome'] ?></td>
            <td><?= $produto['total_vendido'] ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>
