<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$categoria = $_POST['categoria'];

$sql = "UPDATE produto 
        SET nome = '$nome', descricao = '$descricao', preco = '$preco', categoria = '$categoria'
        WHERE id = $id";

if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Produto atualizado com sucesso!'); window.location.href='listar_produto.php';</script>";
} else {
    echo "Erro ao atualizar: " . mysqli_error($conexao);
}
