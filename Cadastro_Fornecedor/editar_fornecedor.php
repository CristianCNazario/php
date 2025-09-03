<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM fornecedor WHERE id = $id";
$res = mysqli_query($conexao, $sql);

$linha = mysqli_fetch_assoc($res);

if (!$linha) {
  die("Fornecedor não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Fornecedor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
 <style>
    body {
      background-color:rgb(160, 177, 187);
    }
  </style>
</head>
<body>

<div class="container mt-5 col-md-6">
  <div class="card p-4 shadow rounded-4 border-0">

      <div class="d-flex justify-content-between">
        <a href="listar_fornecedor.php" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i> Voltar  
        </a>	
      </div>

    <h3 class="text-center mb-4">Editar Fornecedor</h3>

    <form action="atualizar_fornecedor.php" method="POST">
      <input type="hidden" name="id" value="<?= $linha['id'] ?>">

      <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" value="<?= $linha['nome'] ?>" required>
      </div>

      <div class="mb-3">
        <label for="cnpj" class="form-label">CNPJ</label>
        <input type="number" name="cnpj" class="form-control" value="<?= $linha['cnpj'] ?>" required>
      </div>

       <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="text" name="email"  class="form-control" value="<?= $linha['email'] ?>" required>
      </div>


      <div class="mb-3">
        <label for="telefone" class="form-label">Telefone</label>
        <input type="number" name="telefone" class="form-control" value="<?= $linha['telefone'] ?>">
      </div>

      <div class="mb-3">
        <label for="endereco" class="form-label">Endereço</label>
        <input type="text" name="endereco" class="form-control" value="<?= $linha['endereco'] ?>">
      </div>

      <div class="mb-3">
        <label for="cidade" class="form-label">Cidade</label>
        <input type="text" name="cidade" class="form-control" value="<?= $linha['cidade'] ?>">
      </div>

      <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <input type="text" name="estado" class="form-control" value="<?= $linha['estado'] ?>">
      </div>


       <div class="text-center">
        <button type="submit" class="btn btn-success rounded-3">
          <i class="fas fa-save"></i> Atualizar
        </button>
      </div>
      
    </form>
  </div>
</div>

</body>
</html>