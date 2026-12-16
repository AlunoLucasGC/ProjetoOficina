
<?php

// =============================================
// 1 - PROTEÇÃO E CONEXÃO
// =============================================

// Verifica se o usuário está logado.
require_once "protege.php";

// Conecta ao banco de dados.
require_once "conexao.php";


// =============================================
// 2 - VERIFICAR O MÉTODO DE ENVIO
// =============================================

// Verifica se os dados foram enviados pelo método POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: servico_listar.php");
    exit;
}


// =============================================
// 3 - RECEBER E VALIDAR O ID
// =============================================

// Recebe o ID enviado pelo formulário.
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

// Verifica se o ID é inválido ou menor/igual a zero.
if ($id === false || $id === null || $id <= 0) {

    header("Location: servico_listar.php");
    exit;
}


// =============================================
// 4 - PREPARAR A CONSULTA SQL
// =============================================

// Atualiza o campo ativo para 0.
// O registro não será excluído do banco.
//
// A condição ativo = 1 impede que um serviço
// já inativado seja processado novamente.

$sql = "UPDATE servicos
        SET ativo = 0
        WHERE id = ? AND ativo = 1";


// Prepara a consulta.
$stmt = mysqli_prepare($conexao, $sql);

if (!$stmt) {

    die("Erro ao preparar a consulta: " . mysqli_error($conexao));

}


// =============================================
// 5 - VINCULAR O PARÂMETRO
// =============================================

// Vincula o ID ao ponto de interrogação.
// A letra i representa um número inteiro.

mysqli_stmt_bind_param($stmt, "i", $id);


// =============================================
// 6 - EXECUTAR A INATIVAÇÃO
// =============================================

// Executa o UPDATE no banco de dados.

if (mysqli_stmt_execute($stmt)) {

    // Fecha a consulta preparada.
    mysqli_stmt_close($stmt);

    // Retorna para a listagem de serviços.
    header("Location: servico_listar.php");
    exit;

} else {

    // Recupera a mensagem de erro.
    $erroBanco = mysqli_stmt_error($stmt);

    // Fecha a consulta.
    mysqli_stmt_close($stmt);

    die("Erro ao inativar serviço: " . $erroBanco);

}
