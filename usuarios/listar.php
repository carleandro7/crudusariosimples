<?php
// ================================================
// listar.php - Lista todos os usuários (READ)
// ================================================

// Verifica autenticação antes de qualquer coisa
require_once '../includes/session.php';

// Inclui o arquivo de conexão com o banco
require_once '../config/database.php';

// Busca todos os usuários ordenados pelo mais recente
$resultado = $conexao->query(
    "SELECT id, nome, email, tipo, criado_em FROM usuarios ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
    <!-- Folha de estilos externa -->
    <link rel="stylesheet" href="../asstes/css/style.css">
</head>
<body>

<?php require_once '../includes/menu.php'; ?>

<div class="container">

    <h1>Usuários Cadastrados</h1>

    <!-- Botão para ir à página de cadastro -->
    <a href="cadastrar.php" class="btn btn-novo">+ Novo Usuário</a>

    <?php
    // Exibe mensagem de retorno (sucesso ou erro) vinda da URL
    // Ex: listar.php?msg=Usuário+cadastrado!&tipo=sucesso
    if (isset($_GET['msg'])):
        $tipo = in_array($_GET['tipo'], ['sucesso', 'erro']) ? $_GET['tipo'] : 'sucesso';
    ?>
        <div class="alerta <?= $tipo ?>">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>

    <!-- Tabela de usuários -->
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Tipo</th>
                <th>Cadastrado em</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>

            <?php if ($resultado && $resultado->num_rows > 0): ?>

                <?php while ($usuario = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $usuario['id'] ?></td>
                    <td><?= htmlspecialchars($usuario['nome']) ?></td>
                    <td><?= htmlspecialchars($usuario['email']) ?></td>
                    <td>
                        <!-- Badge colorido conforme o tipo -->
                        <span class="badge <?= $usuario['tipo'] ?>">
                            <?= $usuario['tipo'] === 'admin' ? 'Admin' : 'Usuário' ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y H:i', strtotime($usuario['criado_em'])) ?></td>
                    <td>
                        <!-- Link para editar o usuário -->
                        <a href="editar.php?id=<?= $usuario['id'] ?>" class="btn btn-editar">Editar</a>
                        <!-- Link para excluir — pede confirmação via JavaScript -->
                        <a href="excluir.php?id=<?= $usuario['id'] ?>"
                           class="btn btn-excluir"
                           onclick="return confirmarExclusao()">Excluir</a>
                    </td>
                </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <!-- Exibido quando não há nenhum usuário cadastrado -->
                <tr>
                    <td colspan="6" class="sem-dados">Nenhum usuário cadastrado ainda.</td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>

</div>

<!-- JavaScript externo -->
<script src="../asstes/js/script.js"></script>
</body>
</html>
