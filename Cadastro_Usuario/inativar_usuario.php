<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'];

$sql = "UPDATE login SET ativo = 0 WHERE id = $id";
mysqli_query($conexao, $sql);

header("Location: cadastro_usuario.php");
exit ();
?>

