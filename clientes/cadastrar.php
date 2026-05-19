<?php
// ================================================
// cadastrar.php - Formulário e processamento de cadastro de cliente (CREATE)
// ================================================

require_once '../includes/session.php';
require_once '../config/database.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome     = trim($_POST['nome']     ?? '');
    $cpf      = trim($_POST['cpf']      ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    // Valida campos obrigatórios
    if (empty($nome) || empty($cpf) || empty($telefone) || empty($endereco)) {
        $erro = 'Preencha todos os campos obrigatórios.';

    } elseif (strlen(preg_replace('/\D/', '', $cpf)) !== 11) {
        $erro = 'CPF inválido. Informe os 11 dígitos (ex: 123.456.789-01).';

    } else {
        // Prepared statement evita SQL Injection
        $stmt = $conexao->prepare(
            "INSERT INTO clientes (nome, cpf, telefone, endereco) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $nome, $cpf, $telefone, $endereco);

        if ($stmt->execute()) {
            header('Location: listar.php?msg=Cliente+cadastrado+com+sucesso!&tipo=sucesso');
            exit;
        } else {
            $erro = 'Erro ao cadastrar. O CPF informado pode já estar em uso.';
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
    <title>Cadastrar Cliente</title>
    <link rel="stylesheet" href="../asstes/css/style.css">
</head>
<body>

<?php require_once '../includes/menu.php'; ?>

<div class="container">

    <h1>Cadastrar Cliente</h1>

    <a href="listar.php" class="btn btn-voltar">← Voltar</a>

    <?php if ($erro): ?>
        <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="campo">
            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome"
                   value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                   placeholder="Nome completo do cliente" required>
        </div>

        <div class="campo">
            <label for="cpf">CPF *</label>
            <input type="text" id="cpf" name="cpf"
                   value="<?= htmlspecialchars($_POST['cpf'] ?? '') ?>"
                   placeholder="123.456.789-01"
                   maxlength="14" required>
        </div>

        <div class="campo">
            <label for="telefone">Telefone *</label>
            <input type="text" id="telefone" name="telefone"
                   value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>"
                   placeholder="(11) 91234-5678" required>
        </div>

        <div class="campo">
            <label for="endereco">Endereço *</label>
            <input type="text" id="endereco" name="endereco"
                   value="<?= htmlspecialchars($_POST['endereco'] ?? '') ?>"
                   placeholder="Rua, número, bairro, cidade/UF" required>
        </div>

        <div class="campo">
            <button type="submit" class="btn btn-salvar">Cadastrar</button>
        </div>

    </form>

</div>

<script src="../asstes/js/script.js"></script>
</body>
</html>
