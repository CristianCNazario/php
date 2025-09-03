<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color:rgb(160, 177, 187);
    }
    .dashboard-card {
      border-radius: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
      transition: transform 0.2s;
    }
    .dashboard-card:hover {
      transform: scale(1.03);
    }
    .dashboard-icon {
      font-size: 2.5rem;
      color: #0d6efd;
    }
  </style>
</head>


<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="col-md-4 bg-white p-4 rounded shadow">
    <h2 class="text-center mb-4">Login</h2>

    <form action="valida.php" method="post">
      <div class="mb-3">
        <label for="usuario" class="form-label">Login:</label>
        <input type="text" class="form-control" id="usuario" name="usuario" required>
      </div>

      <div class="mb-3">
        <label for="senha" class="form-label">Senha:</label>
        <input type="password" class="form-control" id="senha" name="senha" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-info text-white">Entrar</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>