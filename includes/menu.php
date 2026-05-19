<?php
// ================================================
// menu.php - Menu de navegação principal
// ================================================

// Calcula o caminho base relativo à profundidade da página atual
$depth       = substr_count(trim($_SERVER['PHP_SELF'], '/'), '/');
$base        = str_repeat('../', $depth);
$paginaAtual = basename(dirname($_SERVER['PHP_SELF']));
?>
<nav class="menu-nav">
    <span class="menu-logo">&#9672; Sistema</span>

    <ul class="menu-links">
        <li>
            <a href="<?= $base ?>usuarios/listar.php"
               <?= $paginaAtual === 'usuarios' ? 'class="ativo"' : '' ?>>
               Usuários
            </a>
        </li>
        <li>
            <a href="<?= $base ?>clientes/listar.php"
               <?= $paginaAtual === 'clientes' ? 'class="ativo"' : '' ?>>
               Clientes
            </a>
        </li>
    </ul>

    <div class="menu-usuario">
        Olá, <strong><?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário') ?></strong>
        <a href="<?= $base ?>logout.php" class="btn-logout">Sair</a>
    </div>
</nav>
