<?php

// Inicia a sessão caso ainda não esteja iniciada.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Remove todas as variáveis da sessão.
$_SESSION = [];

// Destrói a sessão.
session_destroy();

// Retorna ao login.
header('Location: index.php');
exit;