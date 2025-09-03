<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$data_venda_inicio = $_GET['data_venda_inicio'] ?? '';
$data_venda_fim = $_GET['data_venda_fim'] ?? '';

$filtro_data_venda = '';
if ($data_venda_inicio && $data_venda_fim) {
  $filtro_data_venda = "AND v.data_venda BETWEEN '$data_venda_inicio' AND '$data_venda_fim'";
}

$sql = "
SELECT v.id, v.data_venda, c.nome AS cliente, SUM(iv.quantidade * iv.preco_unitario) AS total
FROM venda v
JOIN cliente c ON c.id = v.cliente_id
JOIN item_venda iv ON iv.venda_id = v.id
WHERE 1=1 $filtro_data_venda
GROUP BY v.id
ORDER BY v.data_venda DESC
";
$res = mysqli_query($conexao, $sql);


$total_vendas = 0;

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Relatório de Vendas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 <style>
    body {
      background-color:rgb(160, 177, 187);
    }
  </style>

</head>

  <div class="container text-center mt-5">
    <h2>Relatório de Vendas</h2>

    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-3">
        <label class="form-label">Data Venda Início</label>
        <input type="date" name="data_venda_inicio" class="form-control" value="<?= $data_venda_inicio ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Data Venda Fim</label>
        <input type="date" name="data_venda_fim" class="form-control" value="<?= $data_venda_fim ?>">
      </div>
      
      
      <div class="col-md-3 align-items-end  d-flex gap-2">
        <button class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrar</button>
        <a href="painel_relatorio.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Voltar</a> 
      </div>
    </form>  
  </form>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Data Venda</th>
          <th>Cliente</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
      

        <?php while($linha = mysqli_fetch_assoc($res)) { 
          
           $total_vendas += $linha['total'];
        
          ?>
          <tr>
            <td><?= $linha['id'] ?></td>
            <td><?= date('d/m/Y', strtotime($linha['data_venda'])) ?></td>
            <td><?= $linha['cliente'] ?></td>
            <td>R$ <?= number_format($linha['total'], 2, ',', '.') ?></td>
          </tr> 
        <?php } ?>
      </tbody>
    </table>
  </div>

  <div class="mt-4 p-3 bg-white rounded border shadow-sm">
    <h5 class="mb-2">Resumo Vendas</h5>
    <p><strong>Total de Vendas:</strong> R$ <?= number_format($total_vendas, 2, ',', '.') ?></p>
  </div>

</body>
</html>
