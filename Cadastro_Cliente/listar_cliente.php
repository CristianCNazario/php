<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$sql = "SELECT * FROM cliente ORDER BY id DESC";
$res = mysqli_query($conexao, $sql);


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Clientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 <style>
    body {
      background-color:rgb(160, 177, 187);
    }
  </style>
</head>

<div class="container mt-5">
  <h2 class="text-center mb-4">Clientes Cadastrados</h2>

      <div class="d-flex justify-content-between">
          <a href="../painel.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Painel Principal  
          </a>	
          <a href="cadastro_cliente.php" class="btn btn-success mb-3">
            <i class="bi bi-person-add"></i> Novo Cliente
          </a>
     </div>

  <table class="table table-bordered table-hover bg-white">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>CPF</th>
        <th>Nascimento</th>
        <th>Telefone</th>
        <th>Endereço</th>
        <th>Cidade</th>
        <th>Estado</th>
	<th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($linha = mysqli_fetch_assoc($res)) { ?>
        <tr>
          <td><?= $linha['id'] ?></td>
          <td><?= $linha['nome'] ?></td>
          <td><?= $linha['cpf'] ?></td>
           <td>
            <?= ($linha['aniver'] != '0000-00-00' && $linha['aniver'] != null) 
                  ? date('d/m/Y', strtotime($linha['aniver'])) 
                  : '' ?>
			</td>
          <td><?= $linha['telefone'] ?></td>
          <td><?= $linha['endereco'] ?></td>
          <td><?= $linha['cidade'] ?></td>
          <td><?= $linha['estado'] ?></td>
          <td>
            <a href="editar_cliente.php?id=<?= $linha['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
            <a href="excluir_cliente.php?id=<?= $linha['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Tem certeza que deseja excluir este Cliente?')">Excluir</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>