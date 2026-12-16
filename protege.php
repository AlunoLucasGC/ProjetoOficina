<?php

//Verifica se já existe uma sessão já iniciada
if(session_start() === PHP_SESSION_NONE){

    //Inicia a sessão do usuário
    session_start();

}


//Verifica se o usuário está autenticado
if(!isset($_SESSION['usuario_id'])){
    //Redireciona para a tela de Login
    header('Location: index.php');
}







?>