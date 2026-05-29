<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    $caminho_atual = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\");
    $caminho_base = preg_replace("#/(usuarios|tarefas)$#", "", $caminho_atual);

    header("Location: " . $caminho_base . "/login.php");
    exit;
}
?>
