<?php

include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";
include __DIR__ ."/../Cadastro_Usuario/verifica_permissao.php";

$data_inicio = $_GET['data_inicio'] ?? date('Y-m-d');
$data_fim    = $_GET['data_fim'] ?? date('Y-m-d');
$status      = $_GET['status'] ?? '';

$sql = "SELECT * FROM financeiro WHERE 1=1";
if ($data_inicio && $data_fim) {
    $sql .= " AND data BETWEEN '$data_inicio' AND '$data_fim'";
}
if ($status) {
    $sql .= " AND status = '$status'";
}
$sql .= " ORDER BY data DESC";

$res = mysqli_query($conexao, $sql);

$entradas = 0;
$saidas = 0;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: rgb(160, 177, 187);
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Painel Financeiro</h2>
    <div class="d-flex justify-content-between">
        <a href="../painel.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Painel Principal
        </a>    
        <a href="formulario_financeiro.php" class="btn btn-success mb-3">
            <i class="bi bi-calendar2-plus"></i> Novo Lançamento
        </a>
    </div>

    <form class="row g-3 mb-4" method="GET" id="formFiltro">
        <div class="col-md-3">
            <label>Data Início:</label>
            <input type="date" id="data_inicio" name="data_inicio" class="form-control" value="<?= $data_inicio ?>">
        </div>
        <div class="col-md-3">
            <label>Data Fim:</label>
            <input type="date" id="data_fim" name="data_fim" class="form-control" value="<?= $data_fim ?>">
        </div>
        <div class="col-md-3">
            <label>Status:</label>
            <select name="status" class="form-select">
                <option value="">Todos</option>
                <option value="pago" <?= $status == 'pago' ? 'selected' : '' ?>>Pago</option>
                <option value="pendente" <?= $status == 'pendente' ? 'selected' : '' ?>>Pendente</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100">
                <i class="bi bi-funnel"></i> Filtrar
            </button>
        </div>
    </form>

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Data</th>
                <th>Prazo</th>
                <th>Descrição</th>
                <th>Tipo</th>
                <th>Forma Pg</th>
                <th>Valor</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($linha = mysqli_fetch_assoc($res)) {
            if ($linha['tipo'] == 'entrada') $entradas += $linha['valor'];
            if ($linha['tipo'] == 'saida') $saidas += $linha['valor'];
            $dataFormatada = date('d/m/Y', strtotime($linha['data']));
            $prazo_pgtoFormatado = date('d/m/Y', strtotime($linha['prazo_pagamento']));
        ?>
            <tr>
                <td><?= $dataFormatada ?></td>
                <td>
                    <?php
                        $hoje = date('Y-m-d');
                        $prazo_atr = $linha['prazo_pagamento'];
                        $prazo_formatado = $prazo_atr ? date('d/m/Y', strtotime($prazo_atr)) : '-';
                        if ($linha['status'] == 'pendente' && $prazo_atr && $prazo_atr < $hoje) {
                            echo "<span class='text-danger fw-bold'>$prazo_formatado</span>";
                        } else {
                            echo $prazo_formatado;
                        }
                    ?>
                </td>
                <td><?= $linha['descricao'] ?></td>
                <td><?= ucfirst($linha['tipo']) ?></td>
                <td>
                    <?php
                        $cores = [
                            'dinheiro' => 'success',
                            'pix' => 'success',
                            'credito' => 'warning',
                            'debito' => 'info'
                        ];
                        $forma = strtolower($linha['forma_pagamento']);
                        $classe = $cores[$forma] ?? '';
                    ?>
                    <span class="badge bg-<?= $classe ?>"><?= ucfirst($linha['forma_pagamento']) ?></span>
                </td>
                <td>R$ <?= number_format($linha['valor'], 2, ',', '.') ?></td>
                <td>
                    <?php
                        $status_atual = $linha['status'];
                        if ($status_atual == 'pendente' && $prazo_atr && $prazo_atr < $hoje) {
                            echo "<span class='text-danger fw-bold'>Atrasado</span>";
                        } else {
                            echo ucfirst($status_atual);
                        }
                    ?>
                </td>
                <td>
                    <?php if ($linha['status'] == 'pendente') { ?>
                        <a href="marcar_pago.php?id=<?= $linha['id'] ?>&status=pago" class="btn btn-success btn-sm">Marcar como Pago</a>
                    <?php } else { ?>
                        <a href="marcar_pendente.php?id=<?= $linha['id'] ?>&status=pendente" class="btn btn-info btn-sm">Marcar como Pendente</a>
                    <?php } ?>
                    <a href="editar_lancamento.php?id=<?= $linha['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="excluir_lancamento.php?id=<?= $linha['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Tem certeza que deseja excluir este Lançamento?')">Excluir</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="mt-4 p-3 bg-white rounded border shadow-sm">
        <h5 class="mb-2">Resumo Financeiro</h5>
        <p><strong>Total de Entradas:</strong> R$ <?= number_format($entradas, 2, ',', '.') ?></p>
        <p><strong>Total de Saídas:</strong> R$ <?= number_format($saidas, 2, ',', '.') ?></p>
        <p><strong>Saldo:</strong> R$ <?= number_format($entradas - $saidas, 2, ',', '.') ?></p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const campoData_Inicio = document.getElementById('data_inicio');
    const campoData_Fim = document.getElementById('data_fim');

    if (!campoData_Inicio.value && !campoData_Fim.value) {
        
        const hoje = new Date();
        const dia = String(hoje.getDate()).padStart(2, '0');
        const mes = String(hoje.getMonth() + 1).padStart(2, '0');
        const ano = hoje.getFullYear();
        const dataFormatada = `${ano}-${mes}-${dia}`;
        
        campoData_Inicio.value = dataFormatada;
        campoData_Fim.value = dataFormatada;
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (!urlParams.has('data_inicio') && !urlParams.has('data_fim') && !urlParams.has('status')) {
        document.getElementById('formFiltro').submit();
    }
});
</script>

</body>
</html>
