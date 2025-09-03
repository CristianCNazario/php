<?php
include __DIR__ . "/../config.php";
include BASE_PATH . "conexao.php";

$id = $_POST['id'];

$usuario = trim($_POST['usuario'] ?? '');
$usuario = str_replace(' ', '', $usuario);

$senha  = $_POST['senha'];
$status = $_POST['ativo'];
$tipo_novo = $_POST['tipo'];

$sql_tipo = "SELECT tipo FROM login WHERE id = $id";
$res_tipo = mysqli_query($conexao, $sql_tipo);
$linha_tipo = mysqli_fetch_assoc($res_tipo);
$tipo_antigo = $linha_tipo['tipo'];

if (!empty($senha)) {
    $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "UPDATE login 
            SET usuario = '$usuario', tipo = '$tipo_novo', ativo = '$status', senha = '$senha_criptografada' 
            WHERE id = $id";
} else {
    $sql = "UPDATE login 
            SET usuario = '$usuario', tipo = '$tipo_novo', ativo = '$status' 
            WHERE id = $id";
}

if (mysqli_query($conexao, $sql)) {

    if ($tipo_novo !== $tipo_antigo) {

        mysqli_query($conexao, "DELETE FROM usuario_permissoes WHERE usuario_id = $id");

        $sql_permissoes = "SELECT id_tela FROM permissoes_padrao WHERE tipo_usuario = '$tipo_novo'";
        $res_permissoes = mysqli_query($conexao, $sql_permissoes);

        while ($row = mysqli_fetch_assoc($res_permissoes)) {
            $id_tela = $row['id_tela'];
            mysqli_query($conexao, "INSERT INTO usuario_permissoes (usuario_id, permissao_id) VALUES ($id, $id_tela)");
        }
    }
    header("Location: cadastro_usuario.php?msg=editado");
} else {
    echo "Erro ao atualizar: " . mysqli_error($conexao);
}
?>
