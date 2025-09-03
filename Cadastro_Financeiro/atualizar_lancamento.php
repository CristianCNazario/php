<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";


$id = $_POST['id'];
$descricao = $_POST['descricao'];
$tipo = $_POST['tipo'];
$valor = $_POST['valor'];
$data = $_POST['data'];
$status = $_POST['status'];
$prazo = $_POST['prazo_pagamento']??'';
$forma_pagamento = $_POST['forma_pagamento']??'';

if ($forma_pagamento == 'credito') {
    $dataObj = new DateTime($data);
    $dataObj->modify('+30 days');
    $prazo = $dataObj->format('y-m-d');
    $status = 'pendente';
    
} else {
    $prazo = $data;
    $status = 'pago';
}

$sql = "UPDATE financeiro SET 
        descricao = '$descricao',
        tipo = '$tipo',
        valor = '$valor',
        data = '$data',
        status = '$status',
        forma_pagamento = '$forma_pagamento',
        prazo_pagamento = '$prazo'
        WHERE id = $id";

mysqli_query($conexao, $sql);

header("Location: painel_financeiro.php");
exit();
?>
