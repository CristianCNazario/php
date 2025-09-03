<?php

//Faz uma verificação se o usuario tem permissão a acessar as telas. 
function temPermissao($conexao, $usuario_id, $tela) {
    $sql = "SELECT 1 FROM usuario_permissoes up
            JOIN permissoes p ON up.permissao_id = p.id
            WHERE up.usuario_id = ? AND p.tela = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("is", $usuario_id, $tela);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->num_rows > 0;
}
?>