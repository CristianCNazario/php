<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";
include __DIR__ ."/../Cadastro_Usuario/verifica_permissao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Produto</title>  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
 <style>
    body {
      background-color:rgb(160, 177, 187);
    }
  </style>
</head>

<div class="container mt-5 col-md-6">
  <div class="card shadow p-4 rounded-4 border-0">
      
      <div class="d-flex justify-content-between">
          <a href="../painel.php" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i> Painel Principal  
        </a>	
      </div>  

  <h3 class="text-center mb-4">Cadastro de Produto</h3>

    <form action="inserir_produto.php" method="POST">
      <div class="mb-3">
        <label for="nome" class="form-label">Nome do Produto</label>
        <input type="text" name="nome" id="nome" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea name="descricao" id="descricao" rows="3" class="form-control"></textarea>
      </div>

      <div class="mb-3">
        <label for="preco" class="form-label">Preço</label>
        <input type="number" name="preco" id="preco" class="form-control" step="0.01" required>
      </div>

      <div class="mb-4">
        <label for="categoria" class="form-label">Categoria</label>
        <input type="text" name="categoria" id="categoria" class="form-control">
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-success">
          <i class="fas fa-save"></i> Salvar
        </button>
      </div>
	 </form>

<a href="listar_produto.php" class="btn btn-outline-dark btn-lg mt-3">Listar Produtos</a>

   
  </div>
</div>

</body>
</html>