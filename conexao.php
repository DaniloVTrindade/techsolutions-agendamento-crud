<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "empresa_agendamento";

mysqli_report(MYSQLI_REPORT_OFF);

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");
?>
