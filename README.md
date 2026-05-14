# CRUD de Usuários — PHP + MySQL

Sistema web completo para **Cadastrar, Listar, Editar e Excluir** usuários, desenvolvido com PHP puro e MySQL. Ideal para aprendizado de CRUD com boas práticas de segurança.

---

## Sumário

- [Requisitos](#requisitos)
- [Estrutura do Projeto](#estrutura-do-projeto)
- [Instalação e Configuração](#instalação-e-configuração)
- [Banco de Dados](#banco-de-dados)
- [Configuração da Conexão](#configuração-da-conexão)
- [Páginas do Sistema](#páginas-do-sistema)
- [Estilo e JavaScript](#estilo-e-javascript)
- [Segurança](#segurança)
- [Fluxo de Uso](#fluxo-de-uso)
- [Solução de Problemas](#solução-de-problemas)

---

## Requisitos

| Tecnologia | Versão mínima |
|------------|---------------|
| PHP        | 7.4 ou superior |
| MySQL      | 5.7 ou superior |
| Servidor   | Apache ou Nginx (XAMPP, WAMP, Laragon, etc.) |
| Navegador  | Qualquer moderno |

---

## Estrutura do Projeto

```
sitephp/
├── asstes/
│   ├── css/
│   │   └── style.css        # Estilos visuais de todo o sistema
│   ├── imagens/             # Pasta para imagens (uso futuro)
│   └── js/
│       └── script.js        # Validações e confirmações em JavaScript
│
├── config/
│   └── database.php         # Configuração e conexão com o banco de dados
│
├── sql/
│   └── usuarios.sql         # Script SQL para criar o banco e a tabela
│
├── usuarios/
│   ├── listar.php           # Lista todos os usuários (READ)
│   ├── cadastrar.php        # Formulário para criar usuário (CREATE)
│   ├── editar.php           # Formulário para alterar usuário (UPDATE)
│   └── excluir.php          # Remove um usuário (DELETE)
│
└── README.md
```

---

## Instalação e Configuração

### 1. Copiar o projeto para o servidor

Coloque a pasta `sitephp` dentro do diretório raiz do seu servidor:

| Servidor | Diretório raiz |
|----------|---------------|
| XAMPP (Windows/Mac) | `C:\xampp\htdocs\` ou `/Applications/XAMPP/htdocs/` |
| WAMP    | `C:\wamp64\www\` |
| Laragon | `C:\laragon\www\` |
| Linux   | `/var/www/html/` |

### 2. Criar o banco de dados

1. Abra o **phpMyAdmin** (`http://localhost/phpmyadmin`) ou um cliente MySQL.
2. Clique em **Importar** (ou acesse a aba SQL).
3. Selecione o arquivo `sql/usuarios.sql` e execute.

O script irá automaticamente:
- Criar o banco de dados `crud_usuarios`
- Criar a tabela `usuarios` com todos os campos necessários

### 3. Configurar a conexão

Edite o arquivo `config/database.php` com as credenciais do seu MySQL:

```php
define('DB_HOST', 'localhost');      // Host do banco (geralmente localhost)
define('DB_USER', 'root');           // Usuário do MySQL
define('DB_PASS', '');               // Senha do MySQL (em branco no XAMPP padrão)
define('DB_NAME', 'crud_usuarios');  // Nome do banco criado no passo anterior
```

### 4. Acessar o sistema

Abra o navegador e acesse:

```
http://localhost/sitephp/usuarios/listar.php
```

---

## Banco de Dados

### Estrutura da tabela `usuarios`

| Coluna      | Tipo                        | Descrição                          |
|-------------|-----------------------------|------------------------------------|
| `id`        | INT AUTO_INCREMENT PK       | Identificador único do usuário     |
| `nome`      | VARCHAR(100) NOT NULL       | Nome completo                      |
| `email`     | VARCHAR(150) NOT NULL UNIQUE| E-mail (não pode se repetir)       |
| `senha`     | VARCHAR(255) NOT NULL       | Senha criptografada com bcrypt     |
| `tipo`      | ENUM('usuario', 'admin')    | Perfil de acesso do usuário        |
| `criado_em` | TIMESTAMP                   | Data e hora do cadastro (automático)|

### Dados de exemplo (opcional)

O arquivo `usuarios.sql` contém registros comentados para testes. Para ativá-los, remova os `--` das linhas de INSERT. A senha dos exemplos é `123456`.

---

## Configuração da Conexão

**Arquivo:** `config/database.php`

Este arquivo é incluído em todas as páginas do sistema via `require_once`. Ele:

1. Define as constantes de conexão (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
2. Cria o objeto `$conexao` usando **MySQLi orientado a objetos**.
3. Encerra a execução com mensagem de erro se a conexão falhar.
4. Define o charset como `utf8` para suporte a acentos e caracteres especiais.

---

## Páginas do Sistema

### `usuarios/listar.php` — Listagem de Usuários

**Operação:** READ (leitura)

Exibe uma tabela com todos os usuários cadastrados, ordenados do mais recente para o mais antigo.

**O que mostra:**
- ID, Nome, E-mail, Tipo (badge colorido), Data de cadastro
- Botões de ação **Editar** e **Excluir** para cada linha
- Botão **+ Novo Usuário** para ir ao cadastro
- Mensagens de retorno de sucesso/erro após operações (via parâmetro `?msg=...&tipo=...` na URL)

---

### `usuarios/cadastrar.php` — Cadastro de Usuário

**Operação:** CREATE (criação)

Exibe um formulário para adicionar um novo usuário.

**Campos do formulário:**

| Campo  | Obrigatório | Regras                          |
|--------|-------------|---------------------------------|
| Nome   | Sim         | Não pode estar em branco        |
| E-mail | Sim         | Deve ter formato válido; único no banco |
| Senha  | Sim         | Mínimo de 6 caracteres          |
| Tipo   | Sim         | `usuário` ou `admin`            |

**Processamento:**
1. Valida os campos no servidor (PHP) e no cliente (JavaScript).
2. Criptografa a senha com `password_hash()` (bcrypt) antes de salvar.
3. Usa **prepared statements** para inserção segura.
4. Redireciona para `listar.php` com mensagem de sucesso ou exibe erro na tela.

---

### `usuarios/editar.php` — Edição de Usuário

**Operação:** UPDATE (atualização)

Recebe o `id` do usuário via URL (`?id=X`), carrega os dados atuais e exibe um formulário pré-preenchido.

**Comportamento:**
- Se o `id` for inválido ou não existir, redireciona para a listagem com mensagem de erro.
- O campo **Senha é opcional** na edição: se deixado em branco, a senha atual é mantida; se preenchido, deve ter no mínimo 6 caracteres e será re-criptografada.
- Usa **prepared statements** para a atualização segura.

---

### `usuarios/excluir.php` — Exclusão de Usuário

**Operação:** DELETE (exclusão)

Recebe o `id` via URL (`?id=X`), exclui o registro e redireciona para a listagem.

**Comportamento:**
- Valida se o `id` é um número inteiro válido antes de executar.
- Exibe confirmação em JavaScript (`confirmarExclusao()`) antes de seguir o link.
- Usa **prepared statement** para a exclusão segura.
- Redireciona com mensagem de sucesso ou de erro caso o usuário não seja encontrado.

> **Atenção:** A exclusão é permanente e não pode ser desfeita.

---

## Estilo e JavaScript

### `asstes/css/style.css`

Folha de estilos global, incluída em todas as páginas. Define:

| Elemento         | Estilo aplicado                        |
|------------------|----------------------------------------|
| `.container`     | Caixa centralizada, máx. 900px, sombra suave |
| `.btn-novo`      | Verde — ação de adicionar             |
| `.btn-editar`    | Laranja — ação de editar              |
| `.btn-excluir`   | Vermelho — ação de excluir            |
| `.btn-salvar`    | Azul — confirmar formulário           |
| `.btn-voltar`    | Cinza — retornar à listagem           |
| `.badge.admin`   | Badge roxo para perfil Admin          |
| `.badge.usuario` | Badge cinza para perfil Usuário       |
| `.alerta.sucesso`| Caixa verde de feedback positivo      |
| `.alerta.erro`   | Caixa vermelha de feedback negativo   |
| `table`          | Tabela responsiva com listras alternadas |
| `form`           | Campos empilhados com rótulos         |

---

### `asstes/js/script.js`

Arquivo JavaScript com duas funções:

#### `confirmarExclusao()`

Exibe uma caixa de diálogo nativa do navegador pedindo confirmação antes de excluir.
- Retorna `true` → prossegue para `excluir.php`
- Retorna `false` → cancela a ação

#### `validarFormulario(idFormulario, senhaObrigatoria)`

Valida os campos do formulário de cadastro/edição **antes** do envio para o servidor.

| Parâmetro          | Tipo    | Descrição                                              |
|--------------------|---------|--------------------------------------------------------|
| `idFormulario`     | string  | `id` do elemento `<form>` no HTML                      |
| `senhaObrigatoria` | boolean | `true` no cadastro; `false` na edição (senha opcional) |

Verificações realizadas:
1. Nome não pode estar vazio.
2. E-mail não pode estar vazio e deve ter formato válido (`/^[^\s@]+@[^\s@]+\.[^\s@]+$/`).
3. Se `senhaObrigatoria = true`, a senha deve ter no mínimo 6 caracteres.

---

## Segurança

O sistema implementa as seguintes práticas de segurança:

| Prática                  | Onde é aplicada                        |
|--------------------------|----------------------------------------|
| **Prepared Statements**  | Todas as queries SQL (evita SQL Injection) |
| **`password_hash()`**    | Senhas salvas com bcrypt no banco      |
| **`htmlspecialchars()`** | Saída de dados no HTML (evita XSS)     |
| **`filter_var()`**       | Validação de formato de e-mail         |
| **`intval()`**           | Validação de IDs recebidos pela URL    |
| **`in_array()`**         | Validação do campo `tipo` (whitelist)  |
| **`trim()`**             | Remoção de espaços em entradas de texto|

---

## Fluxo de Uso

```
Acesse listar.php
       │
       ├──[ + Novo Usuário ]──► cadastrar.php ──► (preencher e salvar) ──► listar.php
       │
       ├──[ Editar ]──► editar.php?id=X ──► (alterar e salvar) ──► listar.php
       │
       └──[ Excluir ]──► (confirmar no pop-up) ──► excluir.php?id=X ──► listar.php
```

---

## Solução de Problemas

**"Erro de conexão com o banco de dados"**
- Verifique se o MySQL está rodando no seu servidor (ex.: XAMPP Control Panel).
- Confirme os valores em `config/database.php` (host, usuário, senha, nome do banco).
- Certifique-se de ter executado o script `sql/usuarios.sql`.

**Página em branco ou erro 500**
- Ative a exibição de erros do PHP: adicione `ini_set('display_errors', 1); error_reporting(E_ALL);` no topo de `config/database.php` temporariamente.

**Caracteres especiais com problema (acentos)**
- O charset `utf8` já está configurado no banco e na conexão. Verifique se os arquivos PHP estão salvos como **UTF-8 sem BOM**.

**E-mail duplicado ao cadastrar**
- O campo `email` possui restrição `UNIQUE` no banco. O sistema já exibe uma mensagem de erro nesse caso. Use um e-mail diferente.

**Botão Excluir não funciona / não pede confirmação**
- Verifique se o arquivo `asstes/js/script.js` está sendo carregado (inspecione o console do navegador com F12).
