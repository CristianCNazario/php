<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id =          $_POST['id'] ?? null;
$cliente_id =  $_POST['cliente_id'] ?? null;
$data_venda =  $_POST['data_venda'] ?? null;
$produtos =    $_POST['produto_id'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];
$status = $_POST['status'];
$prazo = $_POST['prazo_pagamento']??'';
$forma_pagamento = $_POST['forma_pagamento']??'';

$sql = "UPDATE venda SET cliente_id = '$cliente_id', data_venda = '$data_venda' WHERE id = $id";
mysqli_query($conexao, $sql);

mysqli_query($conexao, "DELETE FROM item_venda WHERE venda_id = $id");


for ($i = 0; $i < count($produtos); $i++) {
    $produto_id = $produtos[$i];
    $quantidade = $quantidades[$i];

    if ($produto_id && $quantidade > 0) {

        $sql_preco = "SELECT preco FROM produto WHERE id = $produto_id";
        $res_preco = mysqli_query($conexao, $sql_preco);
        $preco = mysqli_fetch_assoc($res_preco)['preco'] ?? 0;

        $valor_total = floatval($preco) * intval($quantidade);

        $sql_item = "INSERT INTO item_venda (venda_id, produto_id, quantidade, valor_total) 
                     VALUES ('$id', '$produto_id', '$quantidade', '$valor_total')";
        mysqli_query($conexao, $sql_item);
    }
}

if ($forma_pagamento == 'credito') {
    $dataObj = new DateTime($data_venda);
    $dataObj->modify('+30 days');
    $prazo = $dataObj->format('y-m-d');
    $status = 'pendente';
    
} else {
    $prazo = $data_venda;
    $status = 'pago';
}

$sqlFinanceiro = "UPDATE financeiro 
                  SET valor = '$valor_total',
                  forma_pagamento = '$forma_pagamento',
                  status = '$status',
                  prazo_pagamento = '$prazo'
                  WHERE referencia_id  = $id";

echo $id;

mysqli_query($conexao, $sqlFinanceiro);


header("Location: listar_vendas.php");
exit();