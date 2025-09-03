<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$produto_id = mysqli_real_escape_string($conexao, $_POST['produto_id']);
$quantidade = mysqli_real_escape_string($conexao, $_POST['quantidade']);
$preco_unitario = mysqli_real_escape_string($conexao, $_POST['preco_unitario'] ?? '');
$valor_total = mysqli_real_escape_string($conexao, $_POST['valor_total'] ?? '');
$observacao = mysqli_real_escape_string($conexao, $_POST['observacao'] ?? '');
$fornecedor_id = mysqli_real_escape_string($conexao, $_POST['fornecedor_id']);
$origem = 'entrada';


// Garante que a pasta de notas fiscais exista
$diretorio = 'notas_fiscais/';
if (!is_dir($diretorio)) {
    mkdir($diretorio, 0777, true);
}

// Upload do arquivo PDF da nota fiscal
$nota_fiscal = '';
if (isset($_FILES['nota_fiscal']) && $_FILES['nota_fiscal']['error'] === 0) {
    $nome_arquivo = uniqid() . '_' . basename($_FILES['nota_fiscal']['name']);
    $destino = $diretorio . $nome_arquivo;

    if (move_uploaded_file($_FILES['nota_fiscal']['tmp_name'], $destino)) {
        $nota_fiscal = $nome_arquivo; // Salva só o nome no banco
    }
}


$sql = "INSERT INTO movimentacao_estoque (produto_id, quantidade, observacao, nota_fiscal, fornecedor_id, origem, data_movimentacao, preco_unitario, valor_total) 
        VALUES ('$produto_id', '$quantidade', '$observacao', '$nota_fiscal', '$fornecedor_id', '$origem', CURDATE(), '$preco_unitario', '$valor_total')";

if (mysqli_query($conexao, $sql)) {
    header("Location: ../Cadastro_Financeiro/formulario_financeiro.php?valor=".$valor_total);
    exit();
} else {
    echo "Erro ao salvar: " . mysqli_error($conexao);
}
?>
