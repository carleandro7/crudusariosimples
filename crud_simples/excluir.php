<?php
// ============================================================
// CRUD SIMPLES - excluir.php
// Operação: DELETE (Excluir um registro do banco)
// ============================================================
// Como não usamos JavaScript, fazemos a confirmação com HTML puro:
//
//   1. Usuário clica em "Excluir" na listagem → vem para cá com o ID na URL
//   2. Esta página busca o nome do usuário e mostra uma página de confirmação
//   3. Se confirmar (POST), exclui do banco e volta para a listagem
//   4. Se cancelar, volta para a listagem sem excluir nada
// ============================================================

// Conecta ao banco de dados
require_once '../config/database.php';

// ----------------------------------------------------------
// PASSO 1: Pega e valida o ID que veio na URL
// ----------------------------------------------------------
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: listar.php?msg=ID inválido!');
    exit;
}

// ----------------------------------------------------------
// PASSO 2: Verifica se o usuário confirmou a exclusão (POST)
// ----------------------------------------------------------
// O botão "Confirmar exclusão" envia um formulário com method="post"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pega o ID do campo hidden do formulário (mais confiável que da URL no POST)
    $id = intval($_POST['id'] ?? 0);

    // Prepared Statement para excluir com segurança
    $stmt = $conexao->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param('i', $id); // 'i' = integer
    $stmt->execute();

    // affected_rows conta quantas linhas foram deletadas
    if ($stmt->affected_rows > 0) {
        header('Location: listar.php?msg=Usuário excluído com sucesso!');
    } else {
        header('Location: listar.php?msg=Usuário não encontrado ou já excluído.');
    }

    $stmt->close();
    exit; // Encerra o script após redirecionar
}

// ----------------------------------------------------------
// PASSO 3: Exibe a página de confirmação (apenas se for GET)
// ----------------------------------------------------------
// Busca o nome do usuário para mostrar na confirmação
$stmt = $conexao->prepare("SELECT id, nome FROM usuarios WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Se não encontrou, redireciona
if (!$usuario) {
    header('Location: listar.php?msg=Usuário não encontrado!');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Excluir Usuário</title>
</head>
<body>

    <h1>Confirmar Exclusão</h1>

    <!--
        Exibe o nome do usuário que será excluído.
        Isso ajuda o usuário a ter certeza do que está fazendo.
    -->
    <p>Tem certeza que deseja excluir o usuário <strong><?= htmlspecialchars($usuario['nome']) ?></strong>?</p>
    <p>Esta ação não pode ser desfeita.</p>

    <!--
        Formulário de confirmação (sem JavaScript).
        Ao clicar em "Confirmar", envia POST para esta mesma página.
        O campo hidden carrega o ID que será excluído.
    -->
    <form action="" method="post">

        <!--
            Campo oculto (hidden): não aparece para o usuário na tela,
            mas é enviado junto com o formulário via POST.
            É a forma de passar o ID sem depender da URL.
        -->
        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

        <!-- Botão de confirmação: dispara o POST -->
        <button type="submit">Confirmar exclusão</button>

        <!-- Link para cancelar: volta para a listagem sem fazer nada -->
        <a href="listar.php">Cancelar</a>

    </form>

</body>
</html>
