<?php
// ================================================
// login.php - Página de autenticação
// ================================================

session_start();

// Se já estiver autenticado, redireciona direto para o painel
if (isset($_SESSION['usuario_id'])) {
    header('Location: usuarios/listar.php');
    exit;
}

require_once 'config/database.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Informe o e-mail e a senha.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';

    } else {
        // Busca o usuário pelo e-mail (prepared statement evita SQL Injection)
        $stmt = $conexao->prepare(
            "SELECT id, nome, tipo, senha FROM usuarios WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Regenera o ID de sessão para evitar session fixation
            session_regenerate_id(true);

            $_SESSION['usuario_id']   = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];

            header('Location: usuarios/listar.php');
            exit;
        } else {
            // Mensagem genérica para não revelar qual campo está errado
            $erro = 'E-mail ou senha inválidos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistema</title>
    <link rel="stylesheet" href="asstes/css/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-box">

        <h1>&#9672; Sistema</h1>

        <?php if ($erro): ?>
            <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="seu@email.com"
                       autocomplete="email"
                       required autofocus>
            </div>

            <div class="campo">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha"
                       placeholder="Sua senha"
                       autocomplete="current-password"
                       required>
            </div>

            <div class="campo">
                <button type="submit" class="btn btn-salvar" style="width:100%">
                    Entrar
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>
