<?php
// ================================================
// Arquivo de configuração da conexão com o banco
// ================================================

// Dados de acesso ao banco de dados
define('DB_HOST', '0.tcp.sa.ngrok.io'); // Servidor
define('DB_PORT', 16603);               // Porta ngrok
define('DB_USER', 'root');              // Usuário do banco
define('DB_PASS', '');                  // Senha do banco
define('DB_NAME', 'crud_usuarios');     // Nome do banco

// Cria a conexão usando MySQLi
$conexao = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Verifica se houve erro na conexão
if ($conexao->connect_error) {
    die('Erro de conexão com o banco de dados: ' . $conexao->connect_error);
}

// Define o charset para suportar caracteres especiais (acentos, etc.)
$conexao->set_charset('utf8');


