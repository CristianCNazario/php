<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM cliente WHERE id = $id";

if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Cliente excluído com sucesso!'); window.location.href='listar_cliente.php';</script>";
} else {
    echo "Erro ao excluir: " . mysqli_error($conexao);
}
