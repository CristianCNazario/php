<?php

include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";
include __DIR__ ."/../Cadastro_Usuario/verifica_permissao.php";

$produtos = mysqli_query($conexao, "SELECT id, nome FROM produto ORDER BY nome");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Entrada de Estoque</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: rgb(160, 177, 187);
    }
  </style>
</head>

<body>
<div class="container mt-5 col-md-6">
  <div class="card shadow p-4 rounded-4 border-0">

      <div class="d-flex justify-content-between">
          <a href="../painel.php" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i> Painel Principal  
        </a>	
      </div> 

    <h2 class="mb-4 text-center">Entrada de Estoque</h2>

    <form action="salvar_entrada_estoque.php" method="POST" enctype="multipart/form-data">

        <div class="mb-3">
          <label for="fornecedor" class="form-label">Fornecedor:</label>
          <select name="fornecedor_id" class="form-select" required>
            <option value="">Selecione um fornecedor</option>
            <?php
              $res = mysqli_query($conexao, "SELECT id, nome FROM fornecedor ORDER BY nome");
              while ($row = mysqli_fetch_assoc($res)) {
              echo "<option value='{$row['id']}'>{$row['nome']}</option>";
              }
            ?>
          </select>
        </div>

      <div class="mb-3">
        <label class="form-label">Produto:</label>
        <select name="produto_id" class="form-select" required>
          <option value="">Selecione um produto</option>
          <?php while($p = mysqli_fetch_assoc($produtos)) { ?>
            <option value="<?= $p['id'] ?>"><?= $p['nome'] ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" class="form-control" min="1" required>
      </div>

      <div class="mb-3">
        <label for="preco_unitario" class="form-label">Preço Unitario:</label>
        <input type="number" name="preco_unitario" id="preco_unitario" class="form-control" step="0.01" required>
      </div>

     <div class="mb-3">
        <label class="form-label">Valor Total:</label>
        <input type="text" class="form-control" id="valor_total_tela" readonly>
        <!-- Campo oculto para enviar no POST -->
        <input type="hidden" name="valor_total" id="valor_total">
      </div>


      <div class="mb-3">
        <label class="form-label">Observação (opcional):</label>
        <textarea name="observacao" class="form-control"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Anexar Nota Fiscal (PDF):</label>
        <input type="file" name="nota_fiscal" class="form-control" accept=".pdf">
      </div>

      <div class="d-flex justify-content-evenly">
        <div>
          <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Registrar Entrada</button>
          <a href="relatorio_estoque.php" class="btn btn-info"><i class="bi bi-box-seam"></i> Estoque Atual</a>
          <a href="../Cadastro_Fornecedor/cadastro_fornecedor.php" class="btn btn-primary"><i class="bi bi-person-plus-fill"></i> Cadastro Fornecedor</a>
        </div>
      </div>

    </form>
     <a href="listar_entradas.php" class="btn btn-outline-dark btn-lg mt-3">Listar Entradas</a>
  </div>
</div>

<script>
const quantidadeInput = document.getElementById('quantidade');
const precoInput = document.getElementById('preco_unitario');
const total_tela = document.getElementById('valor_total_tela');
const totalHidden = document.getElementById('valor_total');

function calcularTotal() {
    const quantidade = parseFloat(quantidadeInput.value) || 0;
    const preco = parseFloat(precoInput.value) || 0;
    const total = quantidade * preco;

    // Mostra formatado com R$ e vírgula
    total_tela.value = 'R$ ' + total.toFixed(2).replace('.', ',');
    // Envia no formato normal para o banco
    totalHidden.value = total.toFixed(2);
}

quantidadeInput.addEventListener('input', calcularTotal);
precoInput.addEventListener('input', calcularTotal);
</script>


</body>
</html>