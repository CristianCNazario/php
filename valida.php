<?php
session_start();
$usuario_id = $_SESSION['id'] ?? null;

include __DIR__ . "/config.php";
include BASE_PATH . "conexao.php";

$usuario =$_POST ['usuario']??'';
$senha = $_POST ['senha']??'';
$tipo =  $_POST ['tipo'] ??'';
$status = $_POST['ativo'] ??'';



$stmt = $conexao->prepare("SELECT * FROM login WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

$usuario = $resultado->fetch_assoc();


if ($usuario['ativo'] == 0){
    echo "Usuario Inativo. <a href='login.php'>Tentar novamente</a>";
    exit;
}

if ($usuario && password_verify($senha, $usuario['senha'])) {
    $_SESSION['id'] =    $usuario['id'];
    $_SESSION['usuario'] = $usuario['usuario'];
    $_SESSION['tipo'] = $usuario['tipo'];

    header("Location: painel.php");
} else {
    echo "Login ou senha incorretos. <a href='login.php'>Tentar novamente</a>";
}

$permissoes = [];
$permissaoQuery = $conexao->prepare("SELECT tela FROM permissoes WHERE usuario_id = ? AND permitido = 1");
$permissaoQuery->bind_param("i", $usuario['id']);
$permissaoQuery->execute();
$res = $permissaoQuery->get_result();
while ($linha = $res->fetch_assoc()) {
    $permissoes[] = $linha['tela'];
}

$_SESSION['permissoes'] = $permissoes;

?>