<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = intval($_GET['id']);

// Verifica se existe alguma venda com esse produto
$verifica = mysqli_query($conexao, "SELECT COUNT(*) as total FROM item_venda WHERE produto_id = $id");
$dado = mysqli_fetch_assoc($verifica);

if ($dado['total'] > 0) {
    echo "<script>
        alert('Não é possível excluir: este produto está vinculado a uma venda.');
        window.location.href = 'listar_produto.php';
    </script>";
    exit;
} else {
    mysqli_query($conexao, "DELETE FROM produto WHERE id = $id");
    header("Location: listar_produto.php");
    exit;
}
?>