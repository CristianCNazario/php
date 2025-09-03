<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM login WHERE id = $id";
$res = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_assoc($res);

$status = $linha['ativo'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color:rgb(160, 177, 187);
    }
  </style>
</head>
<body>

<div class="container mt-5 col-md-6">
  <div class="card shadow p-4 rounded-4 border-0">

    <div class="d-flex justify-content-between">
      <a href="cadastro_usuario.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Voltar  
      </a>	
    </div>

    <h3 class="text-center mb-4"><i class="fas fa-user-edit"></i> Editar Usuário</h3>

    <form action="atualizar_usuario.php" method="POST">
      
      <input type="hidden" name="id" value="<?= $linha['id'] ?>">

      <div class="mb-3">
          <div class="col-md-4">
        <label for="ativo" class="form-label">Status:</label>
        <select class="form-control" name="ativo" id="ativo" class="form-control rounded-3" required>
          <option value="1" <?= ($status == 1) ? 'selected' : '' ?>>Ativo</option>
          <option value="0" <?= ($status == 0) ? 'selected' : '' ?>>Inativo</option>
        </select>
      </div>

      <div class="col-md-4">
        <label for="tipo" class="form-label">Tipo de usuário:</label>
          <select class="form-control" name="tipo" id="tipo" required>
            <option value="admin" <?= ($linha['tipo'] == 'admin') ? 'selected' : '' ?>>Administrador</option>
            <option value="vendedor" <?= ($linha['tipo'] == 'vendedor') ? 'selected' : '' ?>>Vendedor</option>
            <option value="estoquista" <?= ($linha['tipo'] == 'estoquista') ? 'selected' : '' ?>>Estoquista</option>
          </select>

      </div> 

      <div class="mb-3">
        <label for="usuario" class="form-label">Login:</label>
        <input type="text" id="usuario" name="usuario" class="form-control rounded-3" value="<?= $linha['usuario'] ?>" required>
      </div>

      <div class="mb-4">
        <label for="senha" class="form-label">Senha:</label>
        <input type="password" id="senha" name="senha" class="form-control rounded-3" placeholder="Deixe em branco para manter a senha atual">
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

