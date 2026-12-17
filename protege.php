
<?php

// Verifica se existe uma sessão ativa.
if (session_status() === PHP_SESSION_NONE) {

    // Inicia a sessão.
    session_start();
}

// Verifica se o usuário está autenticado.
if (!isset($_SESSION['usuario_id'])) {

    // Redireciona para o login.
    header('Location: index.php');

    // Interrompe a execução.
    exit;
}
