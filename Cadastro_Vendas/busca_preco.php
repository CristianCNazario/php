<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";


$id = $_GET['id'] ?? 0;

$sql = "SELECT preco FROM produto WHERE id = $id";
$res = mysqli_query($conexao, $sql);

if ($row = mysqli_fetch_assoc($res)) {
  echo $row['preco'];
} else {
  echo 0;
}
?>
