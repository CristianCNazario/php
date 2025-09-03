<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "ID não informado.";
    exit;
}

// Verifica se é lançamento originada da venda para evitar exclusoes vinculadas com venda 
$sql_verifica = "SELECT origem FROM financeiro WHERE id = $id";
$res = mysqli_query($conexao, $sql_verifica);
$dados = mysqli_fetch_assoc($res);

if ($dados['origem'] === 'venda') {
    echo "❌ Este lançamento está vinculado a uma venda e não pode ser excluído.";
    exit;
}

$sql = "DELETE FROM financeiro WHERE id = $id";
mysqli_query($conexao, $sql);

header("Location: painel_financeiro.php");
exit();
