<?php 
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php"; 

$valor = $_GET['valor'] ?? '';

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lançar Movimento Financeiro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<style>
    body {
      background-color:rgb(160, 177, 187);
    }
</style>
<body>
<div class="container mt-5 col-md-6">
  <div class="card p-4 rounded-4 shadow border-0">
    <h2 class="mb-4 text-center">Lançar Movimento Financeiro</h2>

      <div class="d-flex justify-content-between">
          <a href="painel_financeiro.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Voltar  
          </a>	
     </div>


    <form action="salvar_financeiro.php" method="POST">
      
      <div class="mb-3">
        <label class="form-label">Data Lançamento:</label>
        <input type="date" name="data" id="data" class="form-control" required>
      </div>
    
      <div class="mb-3">
        <label class="form-label">Tipo:</label>
        <select name="tipo" class="form-select"required>
          <option value="entrada">Entrada</option>
          <option value="saida">Saída</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Descrição:</label>
        <input type="text" name="descricao" class="form-control" required>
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
      <div class="mb-3">
        <label class="form-label">Valor:</label>
        <input type="text" name="valor" id="valor" class="form-control" value="<?= $valor ?>" required>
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
  
const valorInput = document.getElementById('valor');

function formatarMoedaBR(valor) {
    let numero = valor.toString().replace(/\D/g, '');
    numero = (numero / 100).toFixed(2) + '';
    numero = numero.replace('.', ',');
    numero = numero.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return 'R$ ' + numero;
}

valorInput.addEventListener('input', () => {
   valorInput.value = formatarMoedaBR(valorInput.value);
});

let valorJS = "<?= $valor ?>";

if (valorJS){
 valorInput.value = formatarMoedaBR(valorJS)
}else {
  valorInput.value = formatarMoedaBR('0');
}

document.addEventListener('DOMContentLoaded', () => {
  const campoData = document.getElementById('data');
  const hoje = new Date();
  
  const dia = String(hoje.getDate()).padStart(2, '0');
  const mes = String(hoje.getMonth() + 1).padStart(2, '0');
  const ano = hoje.getFullYear();
  
  campoData.value = `${ano}-${mes}-${dia}`;
});


</script>

</body>
</html>