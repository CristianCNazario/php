<?php
    include __DIR__ . "/../config.php";
    include BASE_PATH . "conexao.php";

        $usuarios = mysqli_query($conexao, "SELECT id FROM login");
        while ($u = mysqli_fetch_assoc($usuarios)) {
        $uid = $u['id'];

        mysqli_query($conexao, "DELETE FROM usuario_permissoes WHERE usuario_id = $uid");

        if (isset($_POST['permissoes'][$uid])) {
            foreach ($_POST['permissoes'][$uid] as $perm_id) {
                $perm_id = intval($perm_id);
                mysqli_query($conexao, "INSERT INTO usuario_permissoes (usuario_id, permissao_id) VALUES ($uid, $perm_id)");
            }
        }
        }

    header("Location: admin_permissoes.php");
    exit;
?>
