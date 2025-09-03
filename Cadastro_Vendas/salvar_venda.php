<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$cliente_id = $_POST['cliente_id'] ?? null;
$data_venda = $_POST['data_venda'] ?? null;
$produtos = $_POST['produto_id'] ?? []; 
$quantidades = $_POST['quantidade'] ?? [];
$preco_unitario = $_POST ['preco_unitario'] ?? [];
$cliente_nome = $_POST['cliente_nome'] ?? [];
$forma_pagamento = $_POST['forma_pagamento']??[];
$prazo = $_POST['prazo_pagamento'] ?? null;
$status = $_POST['status'] ?? null;

if (!$cliente_id || !$data_venda || empty($produtos)) {
    die("Dados inválidos. Verifique o formulário.");
}

$sql_venda = "INSERT INTO venda (cliente_id, data_venda) VALUES ('$cliente_id', '$data_venda')";
if (!mysqli_query($conexao, $sql_venda)) {
    die("Erro ao salvar venda: " . mysqli_error($conexao));
}

$venda_id = mysqli_insert_id($conexao);
$valor_total = 0;

for ($i = 0; $i < count($produtos); $i++) {
    $produto_id = $produtos[$i];
    $quantidade = $quantidades[$i];

    if ($produto_id && $quantidade > 0) {
       
        $sql_preco = "SELECT preco FROM produto WHERE id = $produto_id";
        $res_preco = mysqli_query($conexao, $sql_preco);
        $preco = mysqli_fetch_assoc($res_preco)['preco'] ?? 0;

        $valor_total_item = floatval($preco) * intval($quantidade);
	    $preco_unitario = $preco;

        $valor_total += $valor_total_item;

        $sql_item = "INSERT INTO item_venda (venda_id, produto_id, quantidade, valor_total, preco_unitario) 
                     VALUES ('$venda_id', '$produto_id', '$quantidade', '$valor_total', '$preco_unitario')";
        if (!mysqli_query($conexao, $sql_item)) {
            echo "Erro ao inserir item da venda: " . mysqli_error($conexao);
        }
    }
}

$sql_mov = "INSERT INTO movimentacao_estoque (produto_id, tipo, quantidade, origem) 
            VALUES ('$produto_id', 'saida', '$quantidade', 'venda')";
mysqli_query($conexao, $sql_mov);


$buscaCliente = mysqli_query($conexao, "SELECT nome FROM cliente WHERE id = $cliente_id");
$cliente = mysqli_fetch_assoc($buscaCliente);

$descricao = "Venda para " . $cliente['nome'];
$tipo = "entrada";

if ($forma_pagamento == 'credito') {
    $dataObj = new DateTime($data_venda);
    $dataObj->modify('+30 days');
    $prazo = $dataObj->format('y-m-d');
    $status = 'pendente';
    
} else {
    $prazo = $data_venda;
    $status = 'pago';
}


$sql_fin = "INSERT INTO financeiro (tipo, descricao, valor, data, status, referencia_id, referencia_tipo, origem, forma_pagamento, prazo_pagamento) 
VALUES ('$tipo', '$descricao', '$valor_total', '$data_venda', '$status', '$venda_id', 'venda', 'venda', '$forma_pagamento', '$prazo')";
mysqli_query($conexao, $sql_fin);

header("Location: listar_vendas.php");
exit();
?>
