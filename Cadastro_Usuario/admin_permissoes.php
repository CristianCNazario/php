<?php
session_start();
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

// Verificação para apenas admin poder acessar
if ($_SESSION['tipo'] != 'admin') {
  header("Location: login.php");
  exit;
}

function formatarNomePermissao($texto) {
    $texto = str_replace('_', ' ', $texto);          // troca _ por espaço
    $texto = ucwords(strtolower($texto));            // coloca as iniciais maiúsculas

    // Ajustes manuais (acentuação e correções específicas)
    $ajustes = [
        'Usuario'    => 'Usuário',
        'Fornecedor' => 'Fornecedor',
        'Estoque'    => 'Estoque',
        'Financeiro' => 'Financeiro',
        'Relatorio'  => 'Relatório',
        'Cliente'    => 'Cliente',
        'Venda'      => 'Venda',
        'Produto'    => 'Produto',
        'Painel'     => 'Painel',
        'Cadastro'   => 'Cadastro',
    ];

    foreach ($ajustes as $original => $correto) {
        $texto = str_replace($original, $correto, $texto);
    }

    return $texto;
}

// Busca usuários
$usuarios = mysqli_query($conexao, "SELECT * FROM login");
// Busca permissões
$permissoes = mysqli_query($conexao, "SELECT * FROM permissoes");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gerenciar Permissões</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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
      color: #aab0b9ff;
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

<div class="container mt-5 text-center">
  <h2 class="mb-4">Gerenciar Permissões dos Usuários</h2>
  <form action="salvar_permissoes.php" method="POST">

    <?php while ($usuario = mysqli_fetch_assoc($usuarios)) { ?>
      <div class="card mb-3">
        <div class="card-header bg-dark text-white">
          <strong><?= htmlspecialchars($usuario['usuario']) ?></strong> (<?= $usuario['tipo'] ?>)
        </div>
        <div class="card-body">
          <div class="row g-3">
          <?php
            mysqli_data_seek($permissoes, 0);
            while ($perm = mysqli_fetch_assoc($permissoes)) {
              $res = mysqli_query($conexao, "SELECT 1 FROM usuario_permissoes 
                  WHERE usuario_id = {$usuario['id']} AND permissao_id = {$perm['id']}");
              $checked = mysqli_num_rows($res) > 0 ? "checked" : "";
          ?>
            <div class="col-md-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" 
                       name="permissoes[<?= $usuario['id'] ?>][]" 
                       value="<?= $perm['id'] ?>" <?= $checked ?>>
                <label class="form-check-label">
                <?= formatarNomePermissao($perm['tela']) ?>
                </label>
              </div>
            </div>
          <?php } ?>
          </div>
        </div>
      </div>
    <?php } ?>
            <div class="text-center">
                <button type="submit" class="btn btn-success">Salvar Permissões</button>      
            </div>
  </form>
</div>
</body>
</html>
