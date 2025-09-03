<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM produto WHERE id = $id";
$res = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Produto</title>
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

<div class="container mt-5 col-md-6">
  <div class="card p-4 shadow rounded-4 border-0">

    <div class="d-flex justify-content-between">
      <a href="listar_produto.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Voltar  
      </a>	
    </div>

    <h3 class="text-center mb-4"><i class="bi bi-brush-fill"></i> Editar Produto</h3>

    <form action="atualizar_produto.php" method="POST">
      <input type="hidden" name="id" value="<?= $linha['id'] ?>">

      <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" value="<?= $linha['nome'] ?>" required>
      </div>

      <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control"><?= $linha['descricao'] ?></textarea>
      </div>

      <div class="mb-3">
        <label for="preco" class="form-label">Preço</label>
        <input type="number" name="preco" step="0.01" class="form-control" value="<?= $linha['preco'] ?>" required>
      </div>

      <div class="mb-3">
        <label for="categoria" class="form-label">Categoria</label>
        <input type="text" name="categoria" class="form-control" value="<?= $linha['categoria'] ?>">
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