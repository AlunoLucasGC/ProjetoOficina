<?php

//Inicia a sessão, caso ainda não esteja iniciada.
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

//Remove todas as variáveis da sessão.
$_SESSION = [];

//Destrói a sessão do usuário
session_destroy();

//Retorna para a tela de login
header('Location: index.php');
exit;


?>