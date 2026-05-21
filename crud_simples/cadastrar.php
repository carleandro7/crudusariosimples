<?php
// ============================================================
// CRUD SIMPLES - cadastrar.php
// Operação: CREATE (Criar/Inserir novo registro no banco)
// ============================================================
// Este arquivo faz duas coisas:
//   1. Exibe o formulário de cadastro (quando o usuário abre a página)
//   2. Processa os dados e salva no banco (quando o formulário é enviado)
//
// Como saber qual momento é?
//   - Se $_SERVER['REQUEST_METHOD'] === 'GET'  → exibe o formulário
//   - Se $_SERVER['REQUEST_METHOD'] === 'POST' → processa e salva
// ============================================================

// Conecta ao banco de dados
require_once '../config/database.php';

// Variável para guardar mensagens de erro
$erro = '';

// ----------------------------------------------------------
// PASSO 1: Verifica se o formulário foi enviado (método POST)
// ----------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // PASSO 2: Captura os dados do formulário
    // trim() remove espaços em branco do início e fim
    // ?? '' significa: se não existir, usa string vazia
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $tipo  = $_POST['tipo']  ?? 'usuario';

    // PASSO 3: Validação — garante que os dados são válidos
    if (empty($nome) || empty($email) || empty($senha)) {

        $erro = 'Preencha todos os campos!';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        // filter_var com FILTER_VALIDATE_EMAIL verifica se o e-mail tem formato válido
        $erro = 'Informe um e-mail válido!';

    } elseif (strlen($senha) < 6) {

        // strlen() conta quantos caracteres tem a string
        $erro = 'A senha deve ter pelo menos 6 caracteres!';

    } else {

        // PASSO 4: Criptografa a senha antes de salvar
        // NUNCA salve a senha em texto puro no banco de dados!
        // password_hash() cria um hash seguro usando bcrypt
        $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

        // Garante que o tipo seja apenas 'usuario' ou 'admin'
        if (!in_array($tipo, ['usuario', 'admin'])) {
            $tipo = 'usuario';
        }

        // PASSO 5: Usa Prepared Statement para inserir no banco
        // Prepared Statement protege contra SQL Injection
        // Os "?" são espaços reservados que serão preenchidos com segurança
        $stmt = $conexao->prepare(
            "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)"
        );

        // bind_param liga os valores nos lugares dos "?"
        // 'ssss' significa que todos os 4 valores são strings (s = string)
        $stmt->bind_param('ssss', $nome, $email, $senhaCriptografada, $tipo);

        // PASSO 6: Executa a instrução SQL
        if ($stmt->execute()) {
            // Sucesso! Redireciona para a listagem com mensagem
            header('Location: listar.php?msg=Usuário cadastrado com sucesso!');
            exit; // Sempre use exit depois de header('Location:...')
        } else {
            $erro = 'Erro ao cadastrar. O e-mail pode já estar em uso.';
        }

        $stmt->close(); // Fecha o statement para liberar memória
    }
}
// Se não foi POST, o código acima é ignorado e o formulário é exibido abaixo
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
</head>
<body>

    <h1>Cadastrar Novo Usuário</h1>

    <a href="listar.php">← Voltar para a lista</a>

    <br><br>

    <?php
    // Exibe a mensagem de erro se existir
    if (!empty($erro)) {
        echo '<p style="color:red;">' . htmlspecialchars($erro) . '</p>';
    }
    ?>

    <!--
        Formulário HTML
        action=""    = envia para a própria página (cadastrar.php)
        method="post" = envia os dados via POST (mais seguro que GET para senhas)
    -->
    <form action="" method="post">

        <label>Nome:</label><br>
        <input type="text" name="nome"><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email"><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha"><br><br>

        <label>Tipo:</label><br>
        <!-- O atributo "name" do select define a chave em $_POST -->
        <select name="tipo">
            <option value="usuario">Usuário</option>
            <option value="admin">Admin</option>
        </select><br><br>

        <!-- Botão que dispara o envio do formulário -->
        <button type="submit">Cadastrar</button>

    </form>

</body>
</html>
