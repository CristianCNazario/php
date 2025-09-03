<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM fornecedor WHERE id = $id";

if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Fornecedor excluído com sucesso!'); window.location.href='listar_fornecedor.php';</script>";
} else {
    echo "Erro ao excluir: " . mysqli_error($conexao);
}
