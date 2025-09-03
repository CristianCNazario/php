<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";


$nome      	= $_POST['nome'] ?? '';
$cpf       	= $_POST['cpf'] ?? '';
$aniver 	= $_POST['aniver'] ?? '';
$telefone  	= $_POST['telefone'] ?? '';
$endereco  	= $_POST['endereco'] ?? '';
$cidade    	= $_POST['cidade'] ?? '';
$estado    	= $_POST['estado'] ?? '';

$sql = "INSERT INTO cliente (nome, cpf, aniver, telefone, endereco, cidade, estado) 
        VALUES ('$nome', '$cpf', '$aniver', '$telefone', '$endereco', '$cidade', '$estado') ";


if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Cliente cadastrado com sucesso!'); window.location.href='cadastro_cliente.php';</script>";
} else {
    echo "Erro ao cadastrar: " . mysqli_error($conexao);
}