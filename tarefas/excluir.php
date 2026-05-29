<?php
include "../auth.php";
include "../conexao.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id > 0) {
    mysqli_query($conexao, "DELETE FROM tarefas WHERE id = $id");
}

header("Location: listar.php?sucesso=excluida");
exit;
?>
