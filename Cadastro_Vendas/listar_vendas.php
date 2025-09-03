<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$sql = "SELECT venda.id, item_venda.quantidade, venda.data_venda,
               cliente.nome AS cliente_nome, 
               produto.nome AS produto_nome, 
               produto.preco 
        FROM venda
        INNER JOIN cliente ON venda.cliente_id = cliente.id
        INNER JOIN item_venda ON item_venda.venda_id = venda.id
        INNER JOIN produto ON item_venda.produto_id = produto.id
        ORDER BY venda.id DESC";

$res = mysqli_query($conexao, $sql);

$vendas = [];

while ($linha = mysqli_fetch_assoc($res)) {
    $id = $linha['id'];
    $produto = $linha['produto_nome'];
    $quantidade = $linha['quantidade'];
    $preco = $linha['preco'];
    $valor = $quantidade * $preco;

    if (!isset($vendas[$id])) {
        $vendas[$id] = [
            'cliente' => $linha['cliente_nome'],
            'data' => date('d/m/Y', strtotime($linha['data_venda'])),
            'produtos' => [],
            'valor_total' => 0
        ];
    }

    if (isset($vendas[$id]['produtos'][$produto])) {
        $vendas[$id]['produtos'][$produto] += $quantidade;
    } else {
        $vendas[$id]['produtos'][$produto] = $quantidade;
    }

    $vendas[$id]['valor_total'] += $valor;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Listar venda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: rgb(160, 177, 187);
    }
    .table th, .table td {
      vertical-align: middle;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <h2 class="text-center mb-4">Venda Realizadas</h2>

  <div class="d-flex justify-content-between">
          <a href="../painel.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Painel Principal  
          </a>	
          <a href="cadastro_venda.php" class="btn btn-success mb-3">
            <i class="bi bi-cart-plus"></i> Nova Venda
          </a>
     </div>

  <table class="table table-bordered table-hover bg-white">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Produtos</th>
        <th>Valor Total</th>
        <th>Data</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($vendas as $id => $venda) { ?>
      <tr>
        <td><?= $id ?></td>
        <td><?= $venda['cliente'] ?></td>
        <td>
          <?php 
            $lista = [];
            foreach ($venda['produtos'] as $nome => $qtd) {
                $lista[] = "$nome ($qtd)";
            }
            echo implode(', ', $lista);
          ?>
        </td>
        <td>R$ <?= number_format($venda['valor_total'], 2, ',', '.') ?></td>
        <td><?= $venda['data'] ?></td>
        <td>
          <a href="editar_venda.php?id=<?= $id ?>" class="btn btn-warning btn-sm">Editar</a>
          <a href="excluir_venda.php?id=<?= $id ?>" class="btn btn-danger btn-sm"
             onclick="return confirm('Tem certeza que deseja excluir esta venda?')">Excluir</a>
          <a href="nota_venda.php?id=<?= $id ?>" target="_blank" class="btn btn-sm btn-secondary">Imprimir</a>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>
