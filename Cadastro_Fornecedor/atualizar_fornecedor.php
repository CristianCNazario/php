<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";


$id        = $_POST['id'] ?? '';
$nome      = $_POST['nome']?? '';
$cnpj      = $_POST['cnpj']?? '';
$email     = $_POST['email']?? '';
$telefone  = $_POST['telefone']?? '';
$endereco  = $_POST['endereco']?? '';
$cidade    = $_POST['cidade']?? '';
$estado    = $_POST['estado']?? '';


$sql = "UPDATE fornecedor 
        SET nome = '$nome', cnpj = '$cnpj', email = '$email', telefone = '$telefone', endereco = '$endereco', cidade ='$cidade', estado = '$estado'
        WHERE id = $id";

if (mysqli_query($conexao, $sql)) {
    echo "<script>alert('Fornecedor atualizado com sucesso!'); window.location.href='listar_fornecedor.php';</script>";
} else {
    echo "Erro ao atualizar: " . mysqli_error($conexao);
}
