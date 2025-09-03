<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";
include 'verifica_permissao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Usuários</title>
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
  <a href="/sistema/painel.php" class="btn btn-secondary">
  <i class="fas fa-arrow-left"></i> Painel Principal  
</a>	
</div>

<div class="container mt-5 text-center">
  <h2>Cadastro de Usuários</h2>

  <form action="inserir_usuario.php" method="POST" class="row g-3 mt-3">
    <div class="row mb-3">
      <div class="col-md-4">
        <label for="usuario" class="form-label">Login:</label>
        <input type="text" class="form-control" name="usuario" id="usuario" required>
      </div>
      <div class="col-md-4">
        <label for="senha" class="form-label">Senha:</label>
        <input type="password" class="form-control" name="senha" id="senha" required>
      </div>
      <div class="col-md-4">
        <label for="tipo" class="form-label">Tipo de usuário:</label>
        <select class="form-control" name="tipo" id="tipo" required>
          <option value="admin">Administrador</option>
          <option value="vendedor">Vendedor</option>
          <option value="estoquista">Estoquista</option>
        </select>
      </div>  
    </div>
      <div class="row">
        <div class="col-md-6">
          <button type="submit" class="btn btn-success w-100">Cadastrar</button>
        </div>
        <div class="col-md-6">
          <a href="admin_permissoes.php" class="btn btn-primary w-100">Permissões</a>
        </div>
      </div>      
  </form>
       
<table class="table table-bordered mt-4">
    <thead class="table-dark">
      <tr>
        <th>Login</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT * FROM login";
      $res = mysqli_query($conexao, $sql);
      while ($linha = mysqli_fetch_assoc($res)) {
        echo "<tr>";
        echo "<td>{$linha['usuario']}</td>";  
        echo "<td>
                <a href='editar_usuario.php?id={$linha['id']}' class='btn btn-warning btn-sm'>Editar</a>
	      </td>";
        echo "</tr>";
      }
?>
    </tbody>
  </table>
</div>

</body>
</html>
 </div>
</div>