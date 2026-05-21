<?php
// ============================================================
// CRUD SIMPLES - listar.php
// Operação: READ (Ler/Listar registros do banco)
// ============================================================
// Este arquivo busca todos os usuários no banco de dados
// e exibe em uma tabela HTML simples, sem CSS e sem JavaScript.
// ============================================================

// Conecta ao banco de dados
// O arquivo database.php cria a variável $conexao
require_once '../config/database.php';

// Executa a consulta SQL para buscar todos os usuários
// ORDER BY id DESC = os mais novos aparecem primeiro
$resultado = $conexao->query("SELECT id, nome, email, tipo FROM usuarios ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Listar Usuários</title>
</head>
<body>

    <h1>Lista de Usuários</h1>

    <!-- Link para a página de cadastro -->
    <a href="cadastrar.php">+ Cadastrar novo usuário</a>

    <br><br>

    <?php
    // Verifica se existe uma mensagem de retorno na URL
    // Exemplo: listar.php?msg=Cadastrado+com+sucesso!
    if (isset($_GET['msg'])) {
        echo '<p>' . htmlspecialchars($_GET['msg']) . '</p>';
    }
    ?>

    <!-- Tabela HTML para exibir os dados -->
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Tipo</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>

            <?php
            // Verifica se a consulta retornou algum resultado
            if ($resultado && $resultado->num_rows > 0):

                // Loop: percorre linha por linha do resultado
                while ($usuario = $resultado->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $usuario['id'] ?></td>

                    <!-- htmlspecialchars() converte caracteres especiais em HTML seguro -->
                    <!-- Isso evita ataques XSS (injeção de código malicioso) -->
                    <td><?= htmlspecialchars($usuario['nome']) ?></td>
                    <td><?= htmlspecialchars($usuario['email']) ?></td>
                    <td><?= $usuario['tipo'] ?></td>
                    <td>
                        <!-- Passa o ID do usuário pela URL para editar -->
                        <a href="editar.php?id=<?= $usuario['id'] ?>">Editar</a>
                        |
                        <!-- Passa o ID do usuário pela URL para excluir -->
                        <!-- A página excluir.php pede confirmação antes de deletar -->
                        <a href="excluir.php?id=<?= $usuario['id'] ?>">Excluir</a>
                    </td>
                </tr>

            <?php
                endwhile; // fim do loop while
            else:
            ?>
                <!-- Exibido quando não há nenhum usuário cadastrado -->
                <tr>
                    <td colspan="5">Nenhum usuário cadastrado ainda.</td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</body>
</html>
