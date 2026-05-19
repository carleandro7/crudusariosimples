<?php
// ================================================
// editar.php - Formulário e processamento de edição de cliente (UPDATE)
// ================================================

require_once '../includes/session.php';
require_once '../config/database.php';

// Obtém e valida o ID da URL
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: listar.php?msg=ID+inválido.&tipo=erro');
    exit;
}

// Busca os dados atuais do cliente
$stmt = $conexao->prepare(
    "SELECT id, nome, cpf, telefone, endereco FROM clientes WHERE id = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cliente) {
    header('Location: listar.php?msg=Cliente+não+encontrado.&tipo=erro');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome     = trim($_POST['nome']     ?? '');
    $cpf      = trim($_POST['cpf']      ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if (empty($nome) || empty($cpf) || empty($telefone) || empty($endereco)) {
        $erro = 'Preencha todos os campos obrigatórios.';

    } elseif (strlen(preg_replace('/\D/', '', $cpf)) !== 11) {
        $erro = 'CPF inválido. Informe os 11 dígitos (ex: 123.456.789-01).';

    } else {
        $stmt = $conexao->prepare(
            "UPDATE clientes SET nome=?, cpf=?, telefone=?, endereco=? WHERE id=?"
        );
        $stmt->bind_param('ssssi', $nome, $cpf, $telefone, $endereco, $id);

        if ($stmt->execute()) {
            header('Location: listar.php?msg=Cliente+atualizado+com+sucesso!&tipo=sucesso');
            exit;
        } else {
            $erro = 'Erro ao atualizar. O CPF informado pode já estar em uso.';
        }

        $stmt->close();
    }

    // Mantém os dados digitados no formulário em caso de erro
    $cliente['nome']     = $nome;
    $cliente['cpf']      = $cpf;
    $cliente['telefone'] = $telefone;
    $cliente['endereco'] = $endereco;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="../asstes/css/style.css">
</head>
<body>

<?php require_once '../includes/menu.php'; ?>

<div class="container">

    <h1>Editar Cliente</h1>

    <a href="listar.php" class="btn btn-voltar">← Voltar</a>

    <?php if ($erro): ?>
        <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="campo">
            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome"
                   value="<?= htmlspecialchars($cliente['nome']) ?>"
                   required>
        </div>

        <div class="campo">
            <label for="cpf">CPF *</label>
            <input type="text" id="cpf" name="cpf"
                   value="<?= htmlspecialchars($cliente['cpf']) ?>"
                   maxlength="14" required>
        </div>

        <div class="campo">
            <label for="telefone">Telefone *</label>
            <input type="text" id="telefone" name="telefone"
                   value="<?= htmlspecialchars($cliente['telefone']) ?>"
                   required>
        </div>

        <div class="campo">
            <label for="endereco">Endereço *</label>
            <input type="text" id="endereco" name="endereco"
                   value="<?= htmlspecialchars($cliente['endereco']) ?>"
                   required>
        </div>

        <div class="campo">
            <button type="submit" class="btn btn-salvar">Salvar Alterações</button>
        </div>

    </form>

</div>

<script src="../asstes/js/script.js"></script>
</body>
</html>
