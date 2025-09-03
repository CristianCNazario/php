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
  <div class="container mt-5">
    <h2 class="mb-4 text-center">Relatório de Clientes</h2>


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
          <th>Total de Compras</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $res = mysqli_query($conexao, "SELECT c.id, c.nome, COUNT(v.id) as total_compras
                                        FROM cliente c
                                        LEFT JOIN venda v ON c.id = v.cliente_id
                                        GROUP BY c.id, c.nome
                                        ORDER BY total_compras DESC");
        while ($cliente = mysqli_fetch_assoc($res)) {
        ?>
          <tr>
            <td><?= $cliente['id'] ?></td>
            <td><?= $cliente['nome'] ?></td>
            <td><?= $cliente['total_compras'] ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>

