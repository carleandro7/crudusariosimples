<?php
// ================================================
// session.php - Inicia sessão e verifica autenticação
// ================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se não estiver logado, redireciona para login
// Funciona tanto para páginas na raiz quanto em subdiretórios
if (!isset($_SESSION['usuario_id'])) {
    $depth = substr_count(trim($_SERVER['PHP_SELF'], '/'), '/');
    $base  = str_repeat('../', $depth);
    header('Location: ' . $base . 'login.php');
    exit;
}
