<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";
include __DIR__ ."/../Cadastro_Usuario/verifica_permissao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Cliente</title>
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

    <h3 class="text-center mb-4">Cadastro de Cliente</h3>

    <form action="inserir_cliente.php" method="POST">
      <div class="mb-3">
        <label for="nome" class="form-label">Nome do Cliente</label>
        <input type="text" name="nome" id="nome" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="cpf" class="form-label">CPF</label>
        <input type="number" name="cpf" id="cpf" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="aniver" class="form-label">Nascimento</label>
        <input type="date" name="aniver" id="aniver" class="form-control" required>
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

    <a href="listar_cliente.php" class="btn btn-outline-dark btn-lg mt-3">Listar Clientes</a>
	
  </div>
</div>

</body>

</html>