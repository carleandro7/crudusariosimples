<?php
// ================================================
// editar.php - Formulário e processamento de edição (UPDATE)
// ================================================

// Verifica autenticação
require_once '../includes/session.php';

// Inclui a conexão com o banco de dados
require_once '../config/database.php';

// Obtém e valida o ID da URL (intval evita valores não numéricos)
$id = intval($_GET['id'] ?? 0);

// Se o ID for inválido, redireciona com erro
if ($id <= 0) {
    header('Location: listar.php?msg=ID+inválido.&tipo=erro');
    exit;
}

// Busca os dados atuais do usuário pelo ID (prepared statement)
$stmt = $conexao->prepare(
    "SELECT id, nome, email, tipo FROM usuarios WHERE id = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Se não encontrou o usuário, redireciona
if (!$usuario) {
    header('Location: listar.php?msg=Usuário+não+encontrado.&tipo=erro');
    exit;
}

$erro = ''; // Armazena mensagem de erro

// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Captura e limpa os dados do formulário
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $tipo  = $_POST['tipo']  ?? 'usuario';
    $senha = $_POST['senha'] ?? ''; // Senha é opcional na edição

    // Garante que o tipo seja válido
    if (!in_array($tipo, ['usuario', 'admin'])) {
        $tipo = 'usuario';
    }

    // --- Validação ---

    if (empty($nome) || empty($email)) {
        $erro = 'Nome e e-mail são obrigatórios.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';

    } elseif ($senha !== '' && strlen($senha) < 6) {
        // Só valida a senha se ela foi preenchida
        $erro = 'Se informar nova senha, ela deve ter no mínimo 6 caracteres.';

    } else {

        // Se uma nova senha foi informada, inclui na atualização
        if ($senha !== '') {
            // Criptografa a nova senha
            $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $conexao->prepare(
                "UPDATE usuarios SET nome=?, email=?, senha=?, tipo=? WHERE id=?"
            );
            $stmt->bind_param('ssssi', $nome, $email, $senhaCriptografada, $tipo, $id);
        } else {
            // Atualiza sem alterar a senha
            $stmt = $conexao->prepare(
                "UPDATE usuarios SET nome=?, email=?, tipo=? WHERE id=?"
            );
            $stmt->bind_param('sssi', $nome, $email, $tipo, $id);
        }

        if ($stmt->execute()) {
            // Sucesso: redireciona para a listagem
            header('Location: listar.php?msg=Usuário+atualizado+com+sucesso!&tipo=sucesso');
            exit;
        } else {
            $erro = 'Erro ao atualizar. O e-mail informado pode já estar em uso.';
        }

        $stmt->close();
    }

    // Atualiza o array local para re-exibir os dados corrigidos no formulário
    $usuario['nome']  = $nome;
    $usuario['email'] = $email;
    $usuario['tipo']  = $tipo;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="../asstes/css/style.css">
</head>
<body>

<?php require_once '../includes/menu.php'; ?>

<div class="container">

    <h1>Editar Usuário #<?= $id ?></h1>

    <!-- Botão para voltar à listagem -->
    <a href="listar.php" class="btn btn-voltar">← Voltar</a>

    <?php if ($erro): ?>
        <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <!-- Formulário de edição preenchido com os dados atuais -->
    <form method="POST" action="" id="formEdicao">

        <!-- Campo: Nome -->
        <div class="campo">
            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome"
                   value="<?= htmlspecialchars($usuario['nome']) ?>" required>
        </div>

        <!-- Campo: E-mail -->
        <div class="campo">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($usuario['email']) ?>" required>
        </div>

        <!-- Campo: Nova senha (opcional) -->
        <div class="campo">
            <label for="senha">Nova Senha</label>
            <input type="password" id="senha" name="senha"
                   placeholder="Deixe em branco para manter a senha atual" minlength="6">
            <small>Preencha somente se quiser alterar a senha.</small>
        </div>

        <!-- Campo: Tipo de usuário -->
        <div class="campo">
            <label for="tipo">Tipo *</label>
            <select id="tipo" name="tipo">
                <option value="usuario" <?= $usuario['tipo'] === 'usuario' ? 'selected' : '' ?>>
                    Usuário
                </option>
                <option value="admin" <?= $usuario['tipo'] === 'admin' ? 'selected' : '' ?>>
                    Admin
                </option>
            </select>
        </div>

        <!-- Botão de envio -->
        <div class="campo">
            <button type="submit" class="btn btn-salvar">Salvar Alterações</button>
        </div>

    </form>

</div>

<script src="../asstes/js/script.js"></script>
</body>
</html>
