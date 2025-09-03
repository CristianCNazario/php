<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";
include __DIR__ ."/../Cadastro_Usuario/verifica_permissao.php";
?>

<?php

$clientes = mysqli_query($conexao, "SELECT id, nome FROM cliente ORDER BY nome");

$produtos = mysqli_query($conexao, "SELECT id, nome, preco FROM produto ORDER BY nome");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Cadastrar Venda</title>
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

      <h2 class="mb-4 text-center">Cadastrar Venda</h2>

      <form action="salvar_venda.php" method="POST">
        <div class="mb-3">
          <label for="data_venda" class="form-label">Data Venda</label>
          <input type="date" name="data_venda" id="data_venda" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="cliente_id" class="form-label">Cliente:</label>
          <select name="cliente_id" class="form-select" required>
            <option value="" disabled selected>Selecione</option>
            <?php while ($c = mysqli_fetch_assoc($clientes)) { ?>
              <option value="<?= $c['id'] ?>"><?= $c['nome'] ?></option>
            <?php } ?>
          </select>
        </div>
        
        <div class="mb-3">
          <label>Forma de Pagamento:</label>
          <select name="forma_pagamento" class="form-select">
            <option value="dinheiro">Dinheiro</option>
            <option value="pix">Pix</option>
            <option value="credito">Cartão de Crédito</option>
            <option value="debito">Cartão de Débito</option>
          </select>
        </div>

        <div id="produtos">
          <div class="row produto-row mb-3">
            <div class="col-md-4">
              <label class="form-label">Produto:</label>
              <select name="produto_id[]" class="form-select produto-select" required>
                <option value="" disabled selected>Selecione</option>
                <?php
                mysqli_data_seek($produtos, 0);
                while ($p = mysqli_fetch_assoc($produtos)) { ?>
                  <option value="<?= $p['id'] ?>" data-preco="<?= $p['preco'] ?>"><?= $p['nome'] ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-2">
              <label class="form-label">Qtd:</label>
              <input type="number" name="quantidade[]" class="form-control quantidade" min="1" value="1" required>
            </div>

            <div class="col-md-3">
              <label class="form-label">Preço:</label>
              <input type="text" class="form-control preco-produto" readonly>
            </div>

            <div class="col-md-3 mb-2">
              <label class="form-label">Total:</label>
              <input type="text" class="form-control total-linha" readonly>
            </div>

            <div class="d-flex align-items-end">
              <button type="button" class="btn btn-danger btn-remover">
                <i class="bi bi-trash"></i>
              </button>
            </div>

          </div>
        </div>

        <button type="button" onclick="adicionarProduto()" class="btn btn-primary mb-3">
            <i class="bi bi-cart-plus"></i> Adicionar Produto
        </button>

        <div class="mb-3 text-end">
          <h5><strong>Total da Venda:</strong> <span id="valorTotal" style="color:red;">R$ 0,00</span></h5>
        </div>

        <button type="submit" class="btn btn-success">
          <i class="fas fa-save"></i> Salvar
        </button>
        <a href="cadastro_venda.php" class="btn btn-danger">
          <i class="bi-x"></i> Cancelar
        </a>        

      </form>
          
        <a href="listar_vendas.php" class="btn btn-outline-dark btn-lg mt-3">Listar Vendas</a>

    </div>
  </div>

 <script>
function atualizarEventosPreco() {
  document.querySelectorAll('.produto-row').forEach(function (row) {
    const select = row.querySelector('.produto-select');
    const qtdInput = row.querySelector('.quantidade');
    const precoInput = row.querySelector('.preco-produto');

    // Atualiza o preço ao selecionar produto
    select.addEventListener('change', () => {
      const preco = parseFloat(select.selectedOptions[0]?.getAttribute('data-preco') || 0);
      precoInput.value = 'R$ ' + preco.toFixed(2).replace('.', ',');
      atualizarTotalLinha(row);
      atualizarTotalGeral();
    });

    // Atualiza total da linha ao alterar quantidade
    qtdInput.addEventListener('input', () => {
      atualizarTotalLinha(row);
      atualizarTotalGeral();
    });
  });
}

function atualizarTotalLinha(row) {
  const select = row.querySelector('.produto-select');
  const qtd = parseFloat(row.querySelector('.quantidade').value) || 0;
  const preco = parseFloat(select.selectedOptions[0]?.getAttribute('data-preco') || 0);
  const total = qtd * preco;
  row.querySelector('.total-linha').value = 'R$ ' + total.toFixed(2).replace('.', ',');
}

function atualizarTotalGeral() {
  let totalGeral = 0;
  document.querySelectorAll('.produto-row').forEach(function (row) {
    const totalTexto = row.querySelector('.total-linha').value.replace('R$', '').replace(',', '.');
    totalGeral += parseFloat(totalTexto) || 0;
  });
  document.getElementById('valorTotal').innerText = 'R$ ' + totalGeral.toFixed(2).replace('.', ',');
}

function adicionarProduto() {
  const originalRow = document.querySelector('.produto-row');
  const novaRow = originalRow.cloneNode(true);

  // Limpa os campos
  novaRow.querySelectorAll('input').forEach(input => {
    if (input.type === 'number') input.value = 1;
    else input.value = '';
  });

  novaRow.querySelector('.preco-produto').value = 'R$ 0,00';
  novaRow.querySelector('.total-linha').value = 'R$ 0,00';
  novaRow.querySelector('.produto-select').selectedIndex = 0;

  document.getElementById('produtos').appendChild(novaRow);
  atualizarEventosPreco();
  adicionarEventosRemover();
}

function adicionarEventosRemover() {
  document.querySelectorAll('.btn-remover').forEach(botao => {
    botao.onclick = () => {
      const linhas = document.querySelectorAll('.produto-row');
      if (linhas.length > 1) {
        botao.closest('.produto-row').remove();
      } else {
        const ultima = linhas[0];
        ultima.querySelectorAll('input').forEach(input => {
          if (input.type === 'number') input.value = 1;
          else input.value = '';
        });
        ultima.querySelector('.preco-produto').value = 'R$ 0,00';
        ultima.querySelector('.total-linha').value = 'R$ 0,00';
        ultima.querySelector('.produto-select').selectedIndex = 0;
      }
      atualizarTotalGeral();
    };
  });
}

// Padroniza campos como R$ 0,00 quando carrega a pagina
function padronizarZeros() {
  document.querySelectorAll('.produto-row').forEach(row => {
    row.querySelector('.preco-produto').value = 'R$ 0,00';
    row.querySelector('.total-linha').value = 'R$ 0,00';
  });
}

document.addEventListener('DOMContentLoaded', () => {
  padronizarZeros();
  atualizarEventosPreco();
  atualizarTotalGeral();
  adicionarEventosRemover();
});

document.addEventListener('DOMContentLoaded', () => {
  const campoData = document.getElementById('data_venda');
  const hoje = new Date();
  
  // Formata para YYYY-MM-DD
  const dia = String(hoje.getDate()).padStart(2, '0');
  const mes = String(hoje.getMonth() + 1).padStart(2, '0');
  const ano = hoje.getFullYear();
  
  campoData.value = `${ano}-${mes}-${dia}`;
});


</script>


</body>
</html>
