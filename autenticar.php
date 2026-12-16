<?php

require "conexao.php";

//Inicia uma sessão ou recupera uma sessão existente.
//Permite guardar informações do usuário enquanto ele navega pelo sistema
session_start();

//Importa o arquivo conexao.php
require "conexao.php";

//Receber os dados do formulário

$login = trim($_POST['login'] ?? '');
$senha = $_POST['senha'] ?? '';


//Validar campos
//Compara o valor e o tipo da variável
if($login === '' || $senha === ''){
    //O parâmetro erro=1 permite exibir mensagem informando que 
    //o login ou a senha estão incorretos
    header("location: index.php?erro=1");

    //Interrompe a execução
    exit;
}

//Preparar consulta
$sql=  "SELECT id,nome, senha FROM usuarios 
WHERE login = ? AND ativo = 1";

$stmt = mysqli_prepare($conexao, $sql);// Prepara a consulta SQL
mysqli_stmt_bind_param($stmt, "s", $login);//Associa o valor do login ao (?) da consulta
mysqli_stmt_execute($stmt);//Executa a execução preparada no banco de dados
$resultado = mysqli_stmt_get_result($stmt);//Recupera o resultado da consulta executada
$usuario = mysqli_fetch_assoc($resultado);//Recupera uma linha do resultado como um array associativo


//Verificar usuário e senha

if($usuario && password_verify($senha,$usuario['senha'])){
    session_regenerate_id(true);

    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    mysqli_stmt_close($stmt);

    header("Location: servico_listar.php");
    exit;
}else{
    mysqli_stmt_close($stmt);
    header("Location: index.php?erro=1");
    exit;
}
