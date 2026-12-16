
<?php

// =============================================
// 1 - PROTEÇÃO E CONEXÃO
// =============================================

// Verifica se o usuário está logado.
require_once "protege.php";

// Conecta ao banco de dados.
require_once "conexao.php";

// Verifica se o formulário foi enviado pelo método POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: servico_listar.php");
    exit;
}

// =============================================
// 2 - LISTA DE CATEGORIAS PERMITIDAS
// =============================================

// As categorias precisam ser as mesmas
// utilizadas no servico_form.php.

$categorias = [
    "Mecânica Geral",
    "Elétrica",
    "Suspensão",
    "Freios",
    "Motor"
];


// =============================================
// 3 - RECEBER OS DADOS DO FORMULÁRIO
// =============================================

// Recebe os dados enviados pelo método POST.

$nome = trim($_POST['nome'] ?? '');

$preco = trim($_POST['preco'] ?? '');

$categoria = trim($_POST['categoria'] ?? '');

$data_cadastro = trim($_POST['data_cadastro'] ?? '');


// Recebe o ID, caso seja uma edição.
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);


// =============================================
// 4 - VALIDAR OS CAMPOS
// =============================================

// Cria um array para guardar as mensagens de erro.
$erros = [];


// Validação do nome.
if ($nome === '') {

    $erros['nome'] = "Informe o nome do serviço.";

}


// Validação do preço.
if ($preco === '' || !is_numeric($preco) || (float) $preco <= 0) {

    $erros['preco'] = "Informe um preço válido.";

}


// Validação da categoria.
if (!in_array($categoria, $categorias, true)) {

    $erros['categoria'] = "Selecione uma categoria válida.";

}


// Validação da data.
$dataValida = DateTime::createFromFormat('!Y-m-d', $data_cadastro);

if (
    !$dataValida ||
    $dataValida->format('Y-m-d') !== $data_cadastro
) {

    $erros['data_cadastro'] = "Informe uma data válida.";

}


// Verifica se o ID recebido é válido.
if ($id === false || ($id !== null && $id <= 0)) {

    header("Location: servico_listar.php");
    exit;

}


// =============================================
// 5 - TRATAR OS ERROS DE VALIDAÇÃO
// =============================================

// Se existir algum erro, não grava no banco.

if (!empty($erros)) {

    // Guarda os dados digitados para não perder
    // o preenchimento do formulário.
    $_SESSION['dados_servico'] = [
        'nome' => $nome,
        'preco' => $preco,
        'categoria' => $categoria,
        'data_cadastro' => $data_cadastro
    ];

    // Guarda as mensagens de erro.
    $_SESSION['erros_servico'] = $erros;

    // Retorna ao formulário.
    if ($id !== null) {

        header("Location: servico_form.php?id=" . $id);

    } else {

        header("Location: servico_form.php");

    }

    exit;
}


// =============================================
// 6 - DECIDIR ENTRE INSERT E UPDATE
// =============================================

// Se não veio ID, significa que é um cadastro.
if ($id === null) {

    // =========================================
    // CADASTRAR NOVO SERVIÇO
    // =========================================

    $sql = "INSERT INTO servicos
            (nome, preco, categoria, data_cadastro)
            VALUES (?, ?, ?, ?)";

    // Prepara a consulta.
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar cadastro: " . mysqli_error($conexao));
    }

    // s = string
    // d = double
    // s = string
    // s = string
    mysqli_stmt_bind_param(
        $stmt,
        "sdss",
        $nome,
        $preco,
        $categoria,
        $data_cadastro
    );

} else {

    // =========================================
    // EDITAR SERVIÇO EXISTENTE
    // =========================================

    $sql = "UPDATE servicos
            SET nome = ?,
                preco = ?,
                categoria = ?,
                data_cadastro = ?
            WHERE id = ? AND ativo = 1";

    // Prepara a consulta.
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar atualização: " . mysqli_error($conexao));
    }

    // s = string
    // d = double
    // s = string
    // s = string
    // i = inteiro
    mysqli_stmt_bind_param(
        $stmt,
        "sdssi",
        $nome,
        $preco,
        $categoria,
        $data_cadastro,
        $id
    );

}


// =============================================
// 7 - EXECUTAR A OPERAÇÃO
// =============================================

// Executa o INSERT ou UPDATE.
if (mysqli_stmt_execute($stmt)) {

    // Fecha a consulta preparada.
    mysqli_stmt_close($stmt);

    // Retorna para a listagem.
    header("Location: servico_listar.php");
    exit;

} else {

    // Guarda o erro antes de fechar a consulta.
    $erroBanco = mysqli_stmt_error($stmt);

    mysqli_stmt_close($stmt);

    die("Erro ao salvar serviço: " . $erroBanco);

}
