<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    
    $sql1 = "DELETE FROM item_venda WHERE venda_id = $id";
    mysqli_query($conexao, $sql1);

    $sql2 = "DELETE FROM venda WHERE id = $id";
    mysqli_query($conexao, $sql2);
}

header("Location: listar_vendas.php");
exit();
?>
