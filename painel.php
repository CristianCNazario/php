<?php
session_start();
$usuario_id = $_SESSION['id'] ?? null;
include __DIR__ ."/config.php";
include BASE_PATH . "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Painel Principal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
<body class="p-4">
  <div class="container text-center">
    <h2 class="mb-4 fw-bold">Bem-vindo,<?=$_SESSION['usuario'] ?>!👋</h2>
    <p class="mb-5 text-muted">Escolha uma das opções para navegar pelo sistema:</p>

    <div class="row row-cols-1 row-cols-md-3 g-4">
      
      <div class="col">
        <a href="Cadastro_Usuario/cadastro_usuario.php" class="text-decoration-none text-dark">
          <div class="card dashboard-card p-4">
            <i class="bi bi-person-circle dashboard-icon"></i>
            <h5 class="mt-3">Cadastro de Usuário</h5>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="Cadastro_Produto/cadastro_produto.php" class="text-decoration-none text-dark">
          <div class="card dashboard-card p-4">
            <i class="bi bi-box-seam dashboard-icon"></i>
            <h5 class="mt-3">Cadastro de Produto</h5>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="Cadastro_Cliente/cadastro_cliente.php" class="text-decoration-none text-dark">
          <div class="card dashboard-card p-4">
            <i class="bi bi-people dashboard-icon"></i>
            <h5 class="mt-3">Cadastro de Cliente</h5>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="Cadastro_Vendas/cadastro_venda.php" class="text-decoration-none text-dark">
          <div class="card dashboard-card p-4">
            <i class="bi bi-cart-fill dashboard-icon"></i>
            <h5 class="mt-3">Vendas</h5>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="Cadastro_Financeiro/painel_financeiro.php" class="text-decoration-none text-dark">
          <div class="card dashboard-card p-4">
            <i class="bi bi-currency-dollar dashboard-icon"></i>
            <h5 class="mt-3">Financeiro</h5>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="Cadastro_Relatorios/painel_relatorio.php" class="text-decoration-none text-dark">
          <div class="card dashboard-card p-4">
            <i class="bi bi-bar-chart-fill dashboard-icon"></i>
            <h5 class="mt-3">Relatórios</h5>
          </div>
        </a>
      </div>

      <div class="col">
        <a href="Cadastro_Estoque/entrada_estoque.php" class="text-decoration-none text-dark">
          <div class="card dashboard-card p-4">
            <i class="bi bi-archive dashboard-icon"></i>
            <h5 class="mt-3">Estoque</h5>
          </div>
        </a>
      </div>    

    </div>

    <div class="mt-5">
      <a href="logout.php" class="btn btn-secondary">Sair</a>
    </div>
  </div>
</body>
</html>
