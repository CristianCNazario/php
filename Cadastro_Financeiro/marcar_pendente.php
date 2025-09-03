<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'] ?? null;

if ($id) {
  mysqli_query($conexao, "UPDATE financeiro SET status = 'pendente' WHERE id = $id");
}

header("Location: painel_financeiro.php");
exit;
