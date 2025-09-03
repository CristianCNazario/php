<?php
session_start();
$usuario_id = $_SESSION['id'] ?? null;

$telaAtual = basename($_SERVER['PHP_SELF'], '.php');

if (!$usuario_id) {
    echo "Usuário não autenticado!";
    exit;
}

$stmt = $conexao->prepare("
    SELECT 1 
    FROM usuario_permissoes up
    JOIN permissoes p ON up.permissao_id = p.id
    WHERE up.usuario_id = ? AND p.tela = ?
");
$stmt->bind_param("is", $usuario_id, $telaAtual);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "Acesso negado!";
    exit;
}
?>
