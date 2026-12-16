
<?php

// =============================================
// 1 - PROTEÇÃO E CONEXÃO
// =============================================

// Verifica se o usuário está logado.
require_once "protege.php";

// Conecta ao banco de dados.
require_once "conexao.php";


// =============================================
// 2 - LISTA DE CATEGORIAS
// =============================================

// Define as categorias permitidas no formulário.
// Essa mesma lista será conferida no servico_salvar.php.

$categorias = [
    "Mecânica Geral",
    "Elétrica",
    "Suspensão",
    "Freios",
    "Motor"
];


// =============================================
// 3 - INICIALIZAR AS VARIÁVEIS
// =============================================

// Verifica se existe um ID na URL.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Inicializa os campos vazios.
// Assim, quando for um cadastro, o formulário
// aparecerá sem informações preenchidas.

$nome = "";
$preco = "";
$categoria = "";
$data_cadastro = date('Y-m-d');


// Inicializa o array de erros.
$erros = [];


// =============================================
// 4 - VERIFICAR SE É UMA EDIÇÃO
// =============================================

// Se o ID for inválido ou menor/igual a zero,
// retorna para a listagem.

if ($id === false || ($id !== null && $id <= 0)) {

    header("Location: servico_listar.php");
    exit;
}


// Se existe um ID, busca o serviço correspondente
// no banco de dados.

if ($id !== null) {

    $sql = "SELECT id, nome, preco, categoria, data_cadastro
            FROM servicos
            WHERE id = ? AND ativo = 1";

    // Prepara a consulta.
    $stmt = mysqli_prepare($conexao, $sql);

    if (!$stmt) {
        die("Erro ao preparar consulta: " . mysqli_error($conexao));
    }

    // Vincula o ID ao ponto de interrogação.
    // A letra i representa inteiro.
    mysqli_stmt_bind_param($stmt, "i", $id);

    // Executa a consulta.
    mysqli_stmt_execute($stmt);

    // Recupera o resultado.
    $resultado = mysqli_stmt_get_result($stmt);

    // Transforma o resultado em array associativo.
    $servico = mysqli_fetch_assoc($resultado);

    // Fecha a consulta.
    mysqli_stmt_close($stmt);

    // Se o serviço não existir ou não estiver ativo,
    // retorna para a listagem.

    if (!$servico) {
        header("Location: servico_listar.php");
        exit;
    }

    // Preenche as variáveis com os dados encontrados.
    $nome = $servico['nome'];
    $preco = $servico['preco'];
    $categoria = $servico['categoria'];
    $data_cadastro = $servico['data_cadastro'];

}


// =============================================
// 5 - RECUPERAR DADOS E ERROS DO FORMULÁRIO
// =============================================

// Recupera os dados digitados anteriormente.
// Isso evita que o usuário perca tudo quando
// algum campo apresentar erro.

if (isset($_SESSION['dados_servico'])) {

    $nome = $_SESSION['dados_servico']['nome'];
    $preco = $_SESSION['dados_servico']['preco'];
    $categoria = $_SESSION['dados_servico']['categoria'];
    $data_cadastro = $_SESSION['dados_servico']['data_cadastro'];

    // Remove os dados da sessão após recuperá-los.
    unset($_SESSION['dados_servico']);
}


// Recupera as mensagens de erro.
$erros = $_SESSION['erros_servico'] ?? [];

// Remove as mensagens da sessão após recuperá-las.
unset($_SESSION['erros_servico']);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Serviços | Sistema Oficina</title>

    <link rel="stylesheet" href="estilo.css">

</head>

<body>

    <h1>Sistema Oficina</h1>

    <hr>

    <!-- Título dinâmico: cadastro ou edição -->
    <h2>

        <?php
        // Se existir ID, mostra Editar serviço.
        // Caso contrário, mostra Cadastrar serviço.

        echo ($id !== null) ? "Editar serviço" : "Cadastrar serviço";
        ?>

    </h2>


    <!-- =========================================
         6 - FORMULÁRIO DE CADASTRO E EDIÇÃO
    ========================================== -->

    <form action="servico_salvar.php" method="POST">


        <?php if ($id !== null): ?>

            <!-- Campo oculto para enviar o ID na edição -->
            <input
                type="hidden"
                name="id"
                value="<?php echo (int) $id; ?>"
            >

        <?php endif; ?>


        <!-- =====================================
             CAMPO NOME
        ====================================== -->

        <label for="nome">Nome do serviço:</label>

        <input
            type="text"
            name="nome"
            id="nome"
            maxlength="100"
            required
            value="<?php echo htmlspecialchars($nome, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <?php if (isset($erros['nome'])): ?>

            <p style="color: red;">
                <?php echo htmlspecialchars($erros['nome'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

        <?php endif; ?>

        <br><br>


        <!-- =====================================
             CAMPO PREÇO
        ====================================== -->

        <label for="preco">Preço (R$):</label>

        <input
            type="number"
            name="preco"
            id="preco"
            step="0.01"
            min="0.01"
            required
            value="<?php echo htmlspecialchars((string) $preco, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <?php if (isset($erros['preco'])): ?>

            <p style="color: red;">
                <?php echo htmlspecialchars($erros['preco'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

        <?php endif; ?>

        <br><br>


        <!-- =====================================
             CAMPO DATA DE CADASTRO
        ====================================== -->

        <label for="data_cadastro">Data de cadastro:</label>

        <input
            type="date"
            name="data_cadastro"
            id="data_cadastro"
            required
            value="<?php echo htmlspecialchars($data_cadastro, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <?php if (isset($erros['data_cadastro'])): ?>

            <p style="color: red;">
                <?php echo htmlspecialchars($erros['data_cadastro'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

        <?php endif; ?>

        <br><br>


        <!-- =====================================
             CAMPO CATEGORIA
        ====================================== -->

        <label for="categoria">Categoria:</label>

        <select name="categoria" id="categoria" required>

            <option value="">Selecione uma categoria</option>

            <?php foreach ($categorias as $opcao): ?>

                <option
                    value="<?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>"
                    <?php echo ($categoria === $opcao) ? 'selected' : ''; ?>
                >

                    <?php echo htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8'); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <?php if (isset($erros['categoria'])): ?>

            <p style="color: red;">
                <?php echo htmlspecialchars($erros['categoria'], ENT_QUOTES, 'UTF-8'); ?>
            </p>

        <?php endif; ?>

        <br><br>


        <!-- =====================================
             BOTÕES
        ====================================== -->

        <button type="submit">

            <?php
            // Altera o texto do botão conforme a operação.
            echo ($id !== null) ? "Salvar alterações" : "Cadastrar serviço";
            ?>

        </button>

        <a href="servico_listar.php">Voltar</a>

    </form>

</body>

</html>
