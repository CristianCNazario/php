<?php

include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$usuario = $_POST['usuario'] ?? '';
$usuario = trim($usuario);
$usuario = str_replace(' ', '', $usuario);
$senha = $_POST['senha'] ?? '';
$tipo  = $_POST['tipo'] ?? '';

// Criptografa a senha antes de salvar
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

// Prepara para inserir no banco
$stmt = $conexao->prepare("INSERT INTO login (usuario, senha, tipo) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $usuario, $senhaHash, $tipo);

if ($stmt->execute()) {
    header("Location: cadastro_usuario.php");
} else {
    echo "Erro ao cadastrar usuário: " . $stmt->error;
}

// Após salvar o usuário:
$id_usuario = mysqli_insert_id($conexao); // pega o id do usuário novo
$tipo = $_POST['tipo'];

// Busca as permissões padrão com base no tipo
$sql = "SELECT id_tela FROM permissoes_padrao WHERE tipo_usuario = '$tipo'";
$res = mysqli_query($conexao, $sql);

// Inserir permissões para o novo usuário
while ($row = mysqli_fetch_assoc($res)) {
    $id_tela = $row['id_tela'];
    mysqli_query($conexao, "INSERT INTO usuario_permissoes (usuario_id, permissao_id) VALUES ('$id_usuario', '$id_tela')");
}


?>
