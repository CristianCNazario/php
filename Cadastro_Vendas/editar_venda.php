<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'] ??"";

$sql = "SELECT preco FROM produto WHERE id = $id";
$res = mysqli_query($conexao, $sql);

if ($row = mysqli_fetch_assoc($res)) {
  echo $row['preco'];
} else {
    0;
}

$sql_venda = "SELECT * FROM venda WHERE id = $id";
$res_venda = mysqli_query($conexao, $sql_venda);
$venda = mysqli_fetch_assoc($res_venda);


$sql_itens = "SELECT iv.*, p.nome, p.preco FROM item_venda iv 
              INNER JOIN produto p ON iv.produto_id = p.id 
              WHERE iv.venda_id = $id";
$res_itens = mysqli_query($conexao, $sql_itens);

$produtos = mysqli_query($conexao, "SELECT id, nome, preco FROM produto ORDER BY nome");

$clientes = mysqli_query($conexao, "SELECT id, nome FROM cliente ORDER BY nome");

$sql_fp = "SELECT forma_pagamento FROM financeiro WHERE referencia_id = $id LIMIT 1";
$res_fp = mysqli_query($conexao, $sql_fp);
$formaPagamento = mysqli_fetch_assoc($res_fp);



?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Venda</title>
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

<div class="container mt-5 col-md-8">
  <div class="card shadow p-4 rounded-4 border-0">

    <div class="d-flex justify-content-between">
      <a href="listar_vendas.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Voltar  
      </a>	
    </div>

    <h2 class="text-center mb-4"><i class="bi bi-brush-fill"></i> Editar Venda</h2>
    <form action="atualizar_venda.php" method="POST">
      <input type="hidden" name="id" value="<?= $venda['id'] ?>">

      <div class="mb-3">
        <label for="data_venda" class="form-label">Data Venda</label>
        <input type="date" name="data_venda" class="form-control" value="<?= $venda['data_venda'] ?>" required>
      </div>

      <div class="mb-3">
        <label for="cliente_id" class="form-label">Cliente</label>
        <select name="cliente_id" class="form-select" required>
          <option value="">Selecione</option>
          <?php while ($c = mysqli_fetch_assoc($clientes)) { ?>
            <option value="<?= $c['id'] ?>" <?= $c['id'] == $venda['cliente_id'] ? 'selected' : '' ?>>
              <?= $c['nome'] ?>
            </option>
          <?php } ?>
        </select>
      </div>
            <div class="mb-3">
                <label for="forma_pagamento" class="form-label">Forma Pagamento:</label>
                <select name="forma_pagamento" class="form-select" required>
                    <option value="dinheiro" <?= $formaPagamento['forma_pagamento'] == 'dinheiro' ? 'selected' : '' ?>>Dinheiro</option>
                    <option value="pix" <?= $formaPagamento['forma_pagamento'] == 'pix' ? 'selected' : '' ?>>Pix</option>
                    <option value="credito" <?= $formaPagamento['forma_pagamento'] == 'credito' ? 'selected' : '' ?>>Credito</option>
                    <option value="debito" <?= $formaPagamento['forma_pagamento'] == 'debito' ? 'selected' : '' ?>>Debito</option>
                </select>
            </div>

      <h5>Produtos</h5>
      <div id="produtos">
        <?php while ($item = mysqli_fetch_assoc($res_itens)) { ?>
          <div class="row produto-row mb-3">
              <input type="hidden" name="item_id[]" value="<?= $item['id'] ?>">
            <div class="col-md-6">
              <label class="form-label">Produto:</label>
          <select name="produto_id[]" class="form-select" required>
                  <option value="">Selecione</option>
                <?php
                    mysqli_data_seek($produtos, 0);
                    while ($p = mysqli_fetch_assoc($produtos)) { ?>
                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $item['produto_id'] ? 'selected' : '' ?>>
                    <?= $p['nome'] ?>
                  </option>
                  <?php } ?>
          </select>
          </div>

  <div class="col-md-2">
    <label class="form-label">Qtd:</label>
    <input type="number" name="quantidade[]" class="form-control" value="<?= $item['quantidade'] ?>" required>
  </div>

  <div class="col-md-2">
    <label class="form-label">Valor Unitário:</label>
    <input type="text" class="form-control preco-produto" name="preco[]" value="<?php echo number_format($item['preco'],2, ',','');?>" readonly>
  </div>

  <div class="col-md-2">
    <label class="form-label">Valor Total:</label>
    <input type="text" class="form-control total-linha" readonly>
  </div>
</div>

        <?php } ?>
        
        <div class="mb-3 text-end">
          <h5 class="mt-3 text-end fw-bold">Total da Venda: <span id="valorTotal" class="text-danger"></span></h5>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-success rounded-3">
          <i class="fas fa-save"></i> Salvar
        </button>
      </div>
    </form>
  </div>
</div>

<script>
 
 document.addEventListener('DOMContentLoaded', function () {
  function formatarPreco(valor) {
    return 'R$ ' + parseFloat(valor).toFixed(2).replace('.', ',');
  }
    function desformatarPreco(texto) {
    return parseFloat(texto.replace('R$ ', '').replace(',', '.')) || 0;
  }

  function atualizarLinha(row) {
    const precoInput = row.querySelector('.preco-produto');
    const quantidadeInput = row.querySelector('input[name="quantidade[]"]');
    const totalInput = row.querySelector('.total-linha');

    const preco = desformatarPreco(precoInput.value);
    const quantidade = parseInt(quantidadeInput.value) || 0;
    const total = preco * quantidade;

    totalInput.value = formatarPreco(total);
    atualizarTotalGeral();
  }

  function atualizarTotalGeral() {
    let total = 0;
    document.querySelectorAll('.total-linha').forEach(function (input) {
      let valor = input.value.replace('R$', '').replace(/\./g, '').replace('.', ',');
      total += desformatarPreco(valor);
    });

    document.getElementById('valorTotal').innerText = formatarPreco(total);
  }

  document.querySelectorAll('.produto-row').forEach(function (row) {
    const produtoSelect = row.querySelector('select[name="produto_id[]"]');
    const precoInput = row.querySelector('.preco-produto');
    const quantidadeInput = row.querySelector('input[name="quantidade[]"]');

    produtoSelect.addEventListener('change', function () {
      const produtoId = this.value;
      if (produtoId) {
        fetch('busca_preco.php?id=' + produtoId)
          .then(response => response.text())
          .then(preco => {
            precoInput.value = preco.replace('.', ',');
            atualizarLinha(row);
          });
      }
    });

    quantidadeInput.addEventListener('input', () => atualizarLinha(row));
    atualizarLinha(row);
  });
});

</script>

</body>
</html>
