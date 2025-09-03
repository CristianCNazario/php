<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$tipo = $_POST['tipo'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$valor = $_POST['valor'] ?? 0;
$data = $_POST['data'] ?? '';
$status = $_POST['status'] ?? '';
$prazo = $_POST['prazo_pagamento']??'';
$forma_pagamento = $_POST['forma_pagamento']??[];

if ($forma_pagamento == 'credito') {
    $dataObj = new DateTime($data);
    $dataObj->modify('+30 days');
    $prazo = $dataObj->format('y-m-d');
    $status = 'pendente';
    
} else {
    $prazo = $data;
    $status = 'pago';
}

$valor = str_replace(['R$', ' '], '', $valor);
$valor = str_replace('.', '', $valor);
$valor = str_replace(',', '.', $valor);
$valor = floatval($valor);

$sql = "INSERT INTO financeiro (tipo, descricao, valor, data, status, forma_pagamento, prazo_pagamento) 
        VALUES ('$tipo', '$descricao', '$valor', '$data', '$status', '$forma_pagamento', '$prazo')";

mysqli_query($conexao, $sql);
header("Location: painel_financeiro.php");
exit();
?>