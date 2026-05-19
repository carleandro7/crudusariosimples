<?php
// ================================================
// cadastrar.php - Formulário e processamento do cadastro (CREATE)
// ================================================

// Verifica autenticação antes de qualquer coisa
require_once '../includes/session.php';

// Inclui a conexão com o banco de dados
require_once '../config/database.php';

$erro = ''; // Armazena mensagens de erro do processamento

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Captura e limpa os dados enviados pelo formulário
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $tipo  = $_POST['tipo']  ?? 'usuario';

    // Garante que o tipo seja um valor válido (evita dados inválidos)
    if (!in_array($tipo, ['usuario', 'admin'])) {
        $tipo = 'usuario';
    }

    // --- Validação dos campos ---

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos obrigatórios.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';

    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter no mínimo 6 caracteres.';

    } else {
        // Criptografa a senha com bcrypt (seguro, nunca salve senha em texto puro)
        $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

        // Usa prepared statement para evitar SQL Injection
        $stmt = $conexao->prepare(
            "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $nome, $email, $senhaCriptografada, $tipo);

        if ($stmt->execute()) {
            // Cadastro realizado: redireciona para a listagem com mensagem de sucesso
            header('Location: listar.php?msg=Usuário+cadastrado+com+sucesso!&tipo=sucesso');
            exit;
        } else {
            // Erro ao inserir (provavelmente e-mail duplicado)
            $erro = 'Erro ao cadastrar. O e-mail informado pode já estar em uso.';
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário</title>
    <link rel="stylesheet" href="../asstes/css/style.css">
</head>
<body>

<?php require_once '../includes/menu.php'; ?>

<div class="container">

    <h1>Cadastrar Usuário</h1>

    <!-- Botão para voltar à listagem -->
    <a href="listar.php" class="btn btn-voltar">← Voltar</a>

    <?php if ($erro): ?>
        <!-- Exibe a mensagem de erro, se houver -->
        <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <!-- Formulário de cadastro -->
    <form method="POST" action="" id="formCadastro">

        <!-- Campo: Nome -->
        <div class="campo">
            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome"
                   value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                   placeholder="Nome completo" required>
        </div>

        <!-- Campo: E-mail -->
        <div class="campo">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="email@exemplo.com" required>
        </div>

        <!-- Campo: Senha -->
        <div class="campo">
            <label for="senha">Senha *</label>
            <input type="password" id="senha" name="senha"
                   placeholder="Mínimo 6 caracteres" required minlength="6">
            <small>A senha será armazenada de forma criptografada.</small>
        </div>

        <!-- Campo: Tipo de usuário -->
        <div class="campo">
            <label for="tipo">Tipo *</label>
            <select id="tipo" name="tipo">
                <option value="usuario" <?= (($_POST['tipo'] ?? 'usuario') === 'usuario') ? 'selected' : '' ?>>
                    Usuário
                </option>
                <option value="admin" <?= (($_POST['tipo'] ?? '') === 'admin') ? 'selected' : '' ?>>
                    Admin
                </option>
            </select>
        </div>

        <!-- Botão de envio -->
        <div class="campo">
            <button type="submit" class="btn btn-salvar">Cadastrar</button>
        </div>

    </form>

</div>

<script src="../asstes/js/script.js"></script>
</body>
</html>
