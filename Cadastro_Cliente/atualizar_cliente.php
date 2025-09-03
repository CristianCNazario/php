<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id        = $_POST['id'] ?? '';
$nome      = $_POST['nome']?? '';
$cpf       = $_POST['cpf']?? '';
$aniver    = $_POST['aniver']?? '';
$telefone  = $_POST['telefone']?? '';
$endereco  = $_POST['endereco']?? '';
$cidade    = $_POST['cidade']?? '';
$estado    = $_POST['estado']?? '';


$sql = "UPDATE cliente 
        SET nome = '$nome', cpf = '$cpf', aniver = '$aniver', telefone = '$telefone', endereco = '$endereco', cidade ='$cidade', estado = '$estado'
        WHERE id = $id";

if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Cliente atualizado com sucesso!'); window.location.href='listar_cliente.php';</script>";
} else {
    echo "Erro ao atualizar: " . mysqli_error($conexao);
}
