<?php
include "../auth.php";
include "../conexao.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id > 0) {
    if ($id == $_SESSION["usuario_id"]) {
        header("Location: listar.php?erro=usuario_logado");
        exit;
    }

    mysqli_query($conexao, "DELETE FROM usuarios WHERE id = $id");
}

header("Location: listar.php?sucesso=excluido");
exit;
?>
