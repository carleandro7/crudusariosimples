<?php
// ================================================
// listar.php - Lista todos os clientes (READ)
// ================================================

require_once '../includes/session.php';
require_once '../config/database.php';

// Busca todos os clientes ordenados pelo mais recente
$resultado = $conexao->query(
    "SELECT id, nome, cpf, telefone, endereco FROM clientes ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <link rel="stylesheet" href="../asstes/css/style.css">
</head>
<body>

<?php require_once '../includes/menu.php'; ?>

<div class="container">

    <h1>Clientes Cadastrados</h1>

    <a href="cadastrar.php" class="btn btn-novo">+ Novo Cliente</a>

    <?php if (isset($_GET['msg'])): ?>
        <?php $tipo = in_array($_GET['tipo'] ?? '', ['sucesso', 'erro']) ? $_GET['tipo'] : 'sucesso'; ?>
        <div class="alerta <?= $tipo ?>">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>Endereço</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>

            <?php if ($resultado && $resultado->num_rows > 0): ?>

                <?php while ($cliente = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $cliente['id'] ?></td>
                    <td><?= htmlspecialchars($cliente['nome']) ?></td>
                    <td><?= htmlspecialchars($cliente['cpf']) ?></td>
                    <td><?= htmlspecialchars($cliente['telefone']) ?></td>
                    <td><?= htmlspecialchars($cliente['endereco']) ?></td>
                    <td>
                        <a href="editar.php?id=<?= $cliente['id'] ?>" class="btn btn-editar">Editar</a>
                        <a href="excluir.php?id=<?= $cliente['id'] ?>"
                           class="btn btn-excluir"
                           onclick="return confirmarExclusao()">Excluir</a>
                    </td>
                </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="6" class="sem-dados">Nenhum cliente cadastrado.</td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>

</div>

<script src="../asstes/js/script.js"></script>
</body>
</html>
