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

function render_sidebar($ativo, $prefixo = "") {
    $nome = isset($_SESSION["usuario_nome"]) ? $_SESSION["usuario_nome"] : "Usuario";
    $email = isset($_SESSION["usuario_email"]) ? $_SESSION["usuario_email"] : "email nao informado";
    ?>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="logo">TS</div>
            <div>
                <strong>TechSolutions</strong>
                <span>Agendamentos</span>
            </div>
        </div>

        <nav>
            <a class="<?php if ($ativo == "dashboard") { echo "active"; } ?>" href="<?php echo $prefixo; ?>dashboard.php">Dashboard</a>
            <a class="<?php if ($ativo == "usuarios") { echo "active"; } ?>" href="<?php echo $prefixo; ?>usuarios/listar.php">Usuários</a>
            <a class="<?php if ($ativo == "tarefas") { echo "active"; } ?>" href="<?php echo $prefixo; ?>tarefas/listar.php">Tarefas</a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-chip">
                <span><?php echo strtoupper(substr($nome, 0, 1)); ?></span>
                <div>
                    <strong><?php echo e($nome); ?></strong>
                    <small><?php echo e($email); ?></small>
                </div>
            </div>
            <a class="logout-link" href="<?php echo $prefixo; ?>logout.php">Sair</a>
        </div>
    </aside>
    <?php
}
?>
