<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id_venda = intval($_GET['id']);

$sql_venda = "
  SELECT v.*, c.nome AS cliente_nome 
  FROM venda v 
  JOIN cliente c ON v.cliente_id = c.id 
  WHERE v.id = $id_venda
";
$venda = mysqli_fetch_assoc(mysqli_query($conexao, $sql_venda));

$sql_itens = "
  SELECT iv.*, p.nome AS produto_nome, p.preco AS preco_unitario
  FROM item_venda iv 
  JOIN produto p ON iv.produto_id = p.id 
  WHERE iv.venda_id = $id_venda
";
$itens = mysqli_query($conexao, $sql_itens);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Nota de Venda</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h2 { text-align: center; margin-bottom: 10px; }
    p { margin: 5px 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background-color: #f0f0f0; }
    .total { text-align: right; font-weight: bold; font-size: 16px; margin-top: 10px; }
    .btn-print { margin-top: 20px; text-align: center; }

    @media print {
      .btn-print {
        display: none;
      }
    }
  </style>
</head>
<body>

  <h2>Nota Fiscal Simples</h2>
  <p><strong>Cliente:</strong> <?= htmlspecialchars($venda['cliente_nome']) ?></p>
  <p><strong>Data:</strong> <?= date('d/m/Y', strtotime($venda['data_venda'])) ?></p>

  <table>
    <thead>
      <tr>
        <th>Produto</th>
        <th>Quantidade</th>
        <th>Preço Unitário</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $total = 0;
      while ($item = mysqli_fetch_assoc($itens)) {
        $subtotal = $item['quantidade'] * $item['preco_unitario'];
        $total += $subtotal;
      ?>
        <tr>
          <td><?= htmlspecialchars($item['produto_nome']) ?></td>
          <td><?= $item['quantidade'] ?></td>
          <td>R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
          <td>R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <p class="total">Total da Venda: R$ <?= number_format($total, 2, ',', '.') ?></p>

  <div class="btn-print">
    <button onclick="window.print()">🖨️ Imprimir</button>
  </div>

</body>
</html>
