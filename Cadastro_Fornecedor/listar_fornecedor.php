<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$sql = "SELECT * FROM fornecedor ORDER BY id DESC";
$res = mysqli_query($conexao, $sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Fornecedores</title>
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
  <h2 class="text-center mb-4">Fornecedores Cadastrados</h2>

   <div class="d-flex justify-content-between align-items-center mb-3">

  <a href="../painel.php" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i> Painel Principal  
  </a>

  <div>
    <a href="../Cadastro_Estoque/entrada_estoque.php" class="btn btn-primary me-2">
      <i class="bi bi-folder-plus"></i> Nova Entrada
    </a>	
    <a href="cadastro_fornecedor.php" class="btn btn-success">
      <i class="bi bi-person-add"></i> Novo Fornecedor
    </a>
  </div>
</div>

  <table class="table table-bordered table-hover bg-white">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>CNPJ</th>
        <th>E-mail</th>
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
          <td><?= $linha['cnpj'] ?></td>
          <td><?= $linha['email'] ?></td>
          <td><?= $linha['telefone'] ?></td>
          <td><?= $linha['endereco'] ?></td>
          <td><?= $linha['cidade'] ?></td>
          <td><?= $linha['estado'] ?></td>
          <td>
            <a href="editar_fornecedor.php?id=<?= $linha['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
            <a href="excluir_fornecedor.php?id=<?= $linha['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Tem certeza que deseja excluir este Fornecedor?')">Excluir</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>