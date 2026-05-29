<?php
function e($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

function status_valido($status) {
    return in_array($status, ["Pendente", "Em andamento", "Concluído"]);
}

function classe_status($status) {
    if ($status == "Concluído") {
        return "done";
    }

    if ($status == "Em andamento") {
        return "progress";
    }

    return "pending";
}
?>
