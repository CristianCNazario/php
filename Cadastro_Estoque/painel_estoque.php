<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";


// Filtros
$data_inicio = $_GET['data_inicio'] ?? '';
$data_fim = $_GET['data_fim'] ?? '';
$status = $_GET['status'] ?? '';

// Montar query com filtros
$sql = "SELECT * FROM financeiro WHERE 1=1";
if ($data_inicio && $data_fim) {
  $sql .= " AND data BETWEEN '$data_inicio' AND '$data_fim'";
}
if ($status) {
  $sql .= " AND status = '$status'";
}
$sql .= " ORDER BY data DESC";

$res = mysqli_query($conexao, $sql);

// Totais
$entradas = 0;
$saidas = 0;

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel Financeiro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <style>
    body {
      background-color:rgb(160, 177, 187);
    }
    .dashboard-card {
      border-radius: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
      transition: transform 0.2s;
    }
    .dashboard-card:hover {
      transform: scale(1.03);
    }
    .dashboard-icon {
      font-size: 2.5rem;
      color: #0d6efd;
    }
  </style>

</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="mb-4">Painel Financeiro</h2>
<a href="formulario_financeiro.php" class="btn btn-success mb-3">Novo Lançamento</a>
<a href="painel.php" class="btn btn-secondary mb-3 float-end">Voltar ao Painel</a>

  <form class="row g-3 mb-4" method="GET">
    <div class="col-md-3">
      <label>Data Início:</label>
      <input type="date" name="data_inicio" class="form-control" value="<?= $data_inicio ?>">
    </div>
    <div class="col-md-3">
      <label>Data Fim:</label>
      <input type="date" name="data_fim" class="form-control" value="<?= $data_fim ?>">
    </div>
    <div class="col-md-3">
      <label>Status:</label>
      <select name="status" class="form-select">
        <option value="">Todos</option>
        <option value="pago" <?= $status == 'pago' ? 'selected' : '' ?>>Pago</option>
        <option value="pendente" <?= $status == 'pendente' ? 'selected' : '' ?>>Pendente</option>
      </select>
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <button class="btn btn-primary w-100">Filtrar</button>
    </div>
  </form>

  <table class="table table-bordered bg-white">
    <thead class="table-light">
      <tr>
        <th>Data</th>
        <th>Descrição</th>
        <th>Tipo</th>
        <th>Valor</th>
        <th>Status</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($linha = mysqli_fetch_assoc($res)) {
        if ($linha['tipo'] == 'entrada') $entradas += $linha['valor'];
        if ($linha['tipo'] == 'saida') $saidas += $linha['valor'];
        $dataFormatada = date('d/m/Y', strtotime($linha['data']));
    ?>
      <tr>
        <td><?= $dataFormatada ?></td>
        <td><?= $linha['descricao'] ?></td>
        <td><?= ucfirst($linha['tipo']) ?></td>
        <td>R$ <?= number_format($linha['valor'], 2, ',', '.') ?></td>
        <td><?= ucfirst($linha['status']) ?></td>
        <td>
          

  <?php if ($linha['status'] == 'pendente') { ?>
    <a href="marcar_pago.php?id=<?= $linha['id'] ?>&status=pago" class="btn btn-success btn-sm">Marcar como Pago</a>
  <?php } else { ?>
    <a href="marcar_pendente.php?id=<?= $linha['id'] ?>&status=pendente" class="btn btn-info btn-sm">Marcar como Pendente</a>
  <?php } ?>

  <a href="editar_lancamento.php?id=<?= $linha['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
  <a href="excluir_lancamento.php?id=<?= $linha['id'] ?>" class="btn btn-danger btn-sm"
     onclick="return confirm('Tem certeza que deseja excluir este Lançamento?')">Excluir</a>
</td>
      </tr>
    <?php } ?>
    </tbody>
  </table>

  <div class="mt-4 p-3 bg-white rounded border shadow-sm">
    <h5 class="mb-2">Resumo Financeiro</h5>
    <p><strong>Total de Entradas:</strong> R$ <?= number_format($entradas, 2, ',', '.') ?></p>
    <p><strong>Total de Saídas:</strong> R$ <?= number_format($saidas, 2, ',', '.') ?></p>
    <p><strong>Saldo:</strong> R$ <?= number_format($entradas - $saidas, 2, ',', '.') ?></p>
  </div>
</div>

</body>
</html>
