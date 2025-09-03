<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$categoria = $_POST['categoria'];

$sql = "INSERT INTO produto (nome, descricao, preco, categoria) 
        VALUES ('$nome', '$descricao', '$preco', '$categoria')";

if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Produto cadastrado com sucesso!'); window.location.href='cadastro_produto.php';</script>";
} else {
    echo "Erro ao cadastrar: " . mysqli_error($conexao);
}