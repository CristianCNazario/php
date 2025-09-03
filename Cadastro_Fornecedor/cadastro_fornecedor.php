<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Fornecedor</title>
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
          <a href="../Cadastro_Estoque/entrada_estoque.php" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i> Voltar 
        </a>	
      </div>
    

    <h3 class="text-center mb-4">Cadastro de Fornecedor</h3>

    <form action="inserir_fornecedor.php" method="POST">
      <div class="mb-3">
        <label for="nome" class="form-label">Nome do Fornecedor</label>
        <input type="text" name="nome" id="nome" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="cnpj" class="form-label">CNPJ</label>
        <input type="number" name="cnpj" id="cnpj" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" name="email" id="email" class="form-control" required>
      </div>

      <div class="mb-4">
        <label for="telefone" class="form-label">Telefone</label>
        <input type="tel" name="telefone" id="telefone" class="form-control">
      </div>
      
      <div class="mb-4">
        <label for="endereco" class="form-label">Endereço</label>
        <input type="text" name="endereco" id="endereco" class="form-control">
      </div>

      <div class="mb-4">
        <label for="cidade" class="form-label">Cidade</label>
        <input type="text" name="cidade" id="cidade" class="form-control">
      </div>

      <div class="mb-4">
        <label for="estado" class="form-label">Estado</label>
        <input type="text" name="estado" id="estado" class="form-control">
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-success">
          <i class="fas fa-save"></i> Salvar
        </button>
      </div>

    	</form>

    <a href="listar_fornecedor.php" class="btn btn-outline-dark btn-lg mt-3">Listar Fornecedores</a>
	
  </div>
</div>

</body>

</html>