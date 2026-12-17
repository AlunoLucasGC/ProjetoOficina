
<?php

// Inicia a sessão.
session_start();

// Importa a conexão com o banco apenas uma vez.
require_once "conexao.php";

// Verifica se o formulário foi enviado por POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Recebe os dados do formulário.
$login = trim($_POST['login'] ?? '');
$senha = $_POST['senha'] ?? '';

// Verifica se os campos estão vazios.
if ($login === '' || $senha === '') {
    header("Location: index.php?erro=1");
    exit;
}

// Prepara a consulta SQL.
$sql = "SELECT id, nome, senha
        FROM usuarios
        WHERE login = ? AND ativo = 1";

$stmt = mysqli_prepare($conexao, $sql);

// Verifica se a consulta foi preparada.
if (!$stmt) {
    die("Erro ao preparar consulta: " . mysqli_error($conexao));
}

// Vincula o login à consulta.
// s = string.
mysqli_stmt_bind_param($stmt, "s", $login);

// Executa a consulta.
mysqli_stmt_execute($stmt);

// Recupera o resultado.
$resultado = mysqli_stmt_get_result($stmt);

// Recupera os dados do usuário.
$usuario = mysqli_fetch_assoc($resultado);

// Verifica usuário e senha.
if ($usuario && password_verify($senha, $usuario['senha'])) {

    // Gera um novo identificador de sessão.
    session_regenerate_id(true);

    // Armazena os dados do usuário na sessão.
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    mysqli_stmt_close($stmt);

    // Redireciona para a listagem.
    header("Location: servico_listar.php");
    exit;

} else {

    mysqli_stmt_close($stmt);

    // Mesma mensagem para login inexistente ou senha incorreta.
    header("Location: index.php?erro=1");
    exit;
}
