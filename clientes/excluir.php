<?php
// ================================================
// excluir.php - Remove um cliente do banco (DELETE)
// ================================================

require_once '../includes/session.php';
require_once '../config/database.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: listar.php?msg=ID+inválido.&tipo=erro');
    exit;
}

// Exclui o cliente pelo ID usando prepared statement
$stmt = $conexao->prepare("DELETE FROM clientes WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header('Location: listar.php?msg=Cliente+excluído+com+sucesso!&tipo=sucesso');
} else {
    header('Location: listar.php?msg=Cliente+não+encontrado+ou+já+excluído.&tipo=erro');
}

$stmt->close();
exit;
