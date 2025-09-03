<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "ID não informado.";
    exit;
}

$sql = "SELECT * FROM financeiro WHERE id = $id";
$res = mysqli_query($conexao, $sql);
$lancamento = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Lançamento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
      background-color:rgb(160, 177, 187);
    }
</style>
</head>
<body>

<div class="container mt-5 col-md-6">
    <div class="card p-4 rounded-4 shadow">

    <div class="d-flex justify-content-between">
      <a href="painel_financeiro.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Voltar  
      </a>	
    </div>

        <h4 class="mb-3 text-center"><i class="bi bi-brush-fill"></i> Editar Lançamento</h4>
        <form action="atualizar_lancamento.php" method="POST" onsubmit="removerMascaraValor()">
            <input type="hidden" name="id" value="<?= $lancamento['id'] ?>">

            <div class="mb-3">
                <label for="data" class="form-label">Data:</label>
                <input type="date" name="data" class="form-control" value="<?= $lancamento['data'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição:</label>
                <input type="text" name="descricao" class="form-control" value="<?= $lancamento['descricao'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo:</label>
                <select name="tipo" class="form-select" required>
                    <option value="entrada" <?= $lancamento['tipo'] == 'entrada' ? 'selected' : '' ?>>Entrada</option>
                    <option value="saida" <?= $lancamento['tipo'] == 'saida' ? 'selected' : '' ?>>Saída</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="forma_pagamento" class="form-label">Forma Pagamento:</label>
                <select name="forma_pagamento" class="form-select" required>
                    <option value="dinheiro" <?= $lancamento['forma_pagamento'] == 'dinheiro' ? 'selected' : '' ?>>Dinheiro</option>
                    <option value="pix" <?= $lancamento['forma_pagamento'] == 'pix' ? 'selected' : '' ?>>Pix</option>
                    <option value="credito" <?= $lancamento['forma_pagamento'] == 'credito' ? 'selected' : '' ?>>Credito</option>
                    <option value="debito" <?= $lancamento['forma_pagamento'] == 'debito' ? 'selected' : '' ?>>Debito</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="valor" class="form-label">Valor:</label>
                <input type="text" id="valor" name="valor" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status:</label>
                <select name="status" class="form-select" required>
                    <option value="pago" <?= $lancamento['status'] == 'pago' ? 'selected' : '' ?>>Pago</option>
                    <option value="pendente" <?= $lancamento['status'] == 'pendente' ? 'selected' : '' ?>>Pendente</option>
                </select>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success rounded-3">
                    <i class="fas fa-save"></i> Atualizar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const valorInput = document.getElementById('valor');

function formatarMoedaBR(valor) {
    let numero = valor.toString().replace(/\D/g, '');
    if (numero === '') numero = '0';
    numero = (numero / 100).toFixed(2) + '';
    numero = numero.replace('.', ',');
    numero = numero.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return 'R$ ' + numero;
}

valorInput.addEventListener('input', () => {
    valorInput.value = formatarMoedaBR(valorInput.value);
});

let valorJS = "<?= $lancamento['valor'] ?>";
if (valorJS) {
    valorInput.value = formatarMoedaBR(valorJS);
} else {
    valorInput.value = formatarMoedaBR('0');
}

// Remove R$ e vírgula antes de enviar ao banco
function removerMascaraValor() {
    let valorLimpo = valorInput.value.replace(/[R$\.\s]/g, '').replace(',', '.');
    valorInput.value = valorLimpo;
}
</script>

</body>
</html>
