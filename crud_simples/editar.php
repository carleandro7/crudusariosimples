<?php
// ============================================================
// CRUD SIMPLES - editar.php
// Operação: UPDATE (Atualizar um registro existente no banco)
// ============================================================
// Fluxo desta página:
//   1. Recebe o ID do usuário pela URL (?id=3)
//   2. Busca os dados atuais desse usuário no banco
//   3. Exibe o formulário com os campos já preenchidos
//   4. Quando o formulário é enviado (POST), atualiza no banco
// ============================================================

// Conecta ao banco de dados
require_once '../config/database.php';

// ----------------------------------------------------------
// PASSO 1: Pega e valida o ID que veio na URL
// ----------------------------------------------------------
// intval() converte para número inteiro (evita valores como "abc" na URL)
$id = intval($_GET['id'] ?? 0);

// Se o ID for 0 ou negativo, redireciona com erro
if ($id <= 0) {
    header('Location: listar.php?msg=ID inválido!');
    exit;
}

// ----------------------------------------------------------
// PASSO 2: Busca os dados atuais do usuário no banco
// ----------------------------------------------------------
// Prepared Statement com "?" para evitar SQL Injection
$stmt = $conexao->prepare("SELECT id, nome, email, tipo FROM usuarios WHERE id = ?");
$stmt->bind_param('i', $id); // 'i' = integer (número inteiro)
$stmt->execute();

// fetch_assoc() retorna os dados como um array associativo
// Ex: $usuario['nome'], $usuario['email'], etc.
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Se não encontrou nenhum usuário com esse ID, redireciona
if (!$usuario) {
    header('Location: listar.php?msg=Usuário não encontrado!');
    exit;
}

// ----------------------------------------------------------
// PASSO 3: Verifica se o formulário foi enviado (POST)
// ----------------------------------------------------------
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Captura e limpa os dados do formulário
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $tipo  = $_POST['tipo']  ?? 'usuario';
    $senha = $_POST['senha'] ?? ''; // Senha é opcional: só atualiza se preenchida

    // Validação
    if (empty($nome) || empty($email)) {
        $erro = 'Nome e e-mail são obrigatórios!';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido!';

    } elseif ($senha !== '' && strlen($senha) < 6) {
        // Só valida o tamanho da senha se ela foi preenchida
        $erro = 'Se informar nova senha, ela deve ter ao menos 6 caracteres!';

    } else {

        // Garante que o tipo seja válido
        if (!in_array($tipo, ['usuario', 'admin'])) {
            $tipo = 'usuario';
        }

        // PASSO 4: Decide qual SQL usar dependendo se a senha foi preenchida
        if ($senha !== '') {
            // Usuário quer trocar a senha: criptografa e inclui no UPDATE
            $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = $conexao->prepare(
                "UPDATE usuarios SET nome=?, email=?, senha=?, tipo=? WHERE id=?"
            );
            // 's' = string, 'i' = integer
            $stmt->bind_param('ssssi', $nome, $email, $senhaCriptografada, $tipo, $id);

        } else {
            // Senha não preenchida: atualiza só nome, email e tipo
            $stmt = $conexao->prepare(
                "UPDATE usuarios SET nome=?, email=?, tipo=? WHERE id=?"
            );
            $stmt->bind_param('sssi', $nome, $email, $tipo, $id);
        }

        // PASSO 5: Executa o UPDATE
        if ($stmt->execute()) {
            header('Location: listar.php?msg=Usuário atualizado com sucesso!');
            exit;
        } else {
            $erro = 'Erro ao atualizar. O e-mail pode já estar em uso.';
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>

    <h1>Editar Usuário</h1>

    <a href="listar.php">← Voltar para a lista</a>

    <br><br>

    <?php
    if (!empty($erro)) {
        echo '<p style="color:red;">' . htmlspecialchars($erro) . '</p>';
    }
    ?>

    <!--
        Formulário de edição.
        Diferença do cadastro: os campos já vêm preenchidos com os dados atuais.
        Usamos o array $usuario['campo'] para preencher os valores (value="...").
    -->
    <form action="" method="post">

        <label>Nome:</label><br>
        <!-- value="..." preenche o campo com o valor atual do banco -->
        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>"><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>"><br><br>

        <label>Nova Senha (deixe em branco para não alterar):</label><br>
        <!-- Campo de senha NÃO é preenchido por segurança -->
        <input type="password" name="senha"><br><br>

        <label>Tipo:</label><br>
        <select name="tipo">
            <!--
                selected: marca a opção que corresponde ao valor atual do banco.
                O ternário ($usuario['tipo'] === 'usuario' ? 'selected' : '')
                verifica se o tipo atual é 'usuario'; se sim, adiciona selected.
            -->
            <option value="usuario" <?= $usuario['tipo'] === 'usuario' ? 'selected' : '' ?>>Usuário</option>
            <option value="admin"   <?= $usuario['tipo'] === 'admin'   ? 'selected' : '' ?>>Admin</option>
        </select><br><br>

        <button type="submit">Salvar alterações</button>

    </form>

</body>
</html>
