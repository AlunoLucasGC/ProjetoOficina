<?php

$host = "localhost";
$usuario = "root";
$senha = "123456";
$banco = "banco_oficina";

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro de conexão com o banco " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");
