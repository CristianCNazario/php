<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";



$nome      	= $_POST['nome'] ?? '';
$cnpj       = $_POST['cnpj'] ?? '';
$email 	    = $_POST['email'] ?? '';
$telefone  	= $_POST['telefone'] ?? '';
$endereco  	= $_POST['endereco'] ?? '';
$cidade    	= $_POST['cidade'] ?? '';
$estado    	= $_POST['estado'] ?? '';

$sql = "INSERT INTO fornecedor (nome, cnpj, email, telefone, endereco, cidade, estado) 
        VALUES ('$nome', '$cnpj', '$email', '$telefone', '$endereco', '$cidade', '$estado') ";


if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Fornecedor cadastrado com sucesso!'); window.location.href='cadastro_fornecedor.php';</script>";
} else {
    echo "Erro ao cadastrar: " . mysqli_error($conexao);
}
