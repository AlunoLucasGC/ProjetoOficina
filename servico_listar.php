
<?php

// =============================================
// 1. PROTEÇÃO E CONEXÃO
// =============================================

// Verifica se o usuário está autenticado.
require_once "protege.php";

// Conecta ao banco de dados.
require_once "conexao.php";


// =============================================
// 2. RECEBER A BUSCA
// =============================================

// Recebe o texto digitado no campo de pesquisa.
// Caso não exista uma busca, utiliza uma string vazia.
$busca = trim($_GET['busca'] ?? '');

// Adiciona os curingas para pesquisar parte do nome.
$curinga = "%" . $busca . "%";


// =============================================
// 3. CONSULTA SQL
// =============================================

// Seleciona os serviços ativos.
// LIKE permite pesquisar pelo nome.
// ORDER BY organiza os serviços em ordem alfabética.
$sql = "SELECT id, nome, preco, categoria, data_cadastro
        FROM servicos
        WHERE ativo = 1 AND nome LIKE ?
        ORDER BY nome ASC";


// =============================================
// 4. PREPARED STATEMENT
// =============================================

// Prepara a consulta SQL.
$stmt = mysqli_prepare($conexao, $sql);

if (!$stmt) {
    die("Erro ao preparar a consulta: " . mysqli_error($conexao));
}

// Vincula o texto pesquisado ao ponto de interrogação.
// A letra s indica que o parâmetro é uma string.
mysqli_stmt_bind_param($stmt, "s", $curinga);

// Executa a consulta.
mysqli_stmt_execute($stmt);

// Recupera os resultados da consulta.
$resultado = mysqli_stmt_get_result($stmt);


// =============================================
// 5. ARMAZENAR OS SERVIÇOS
// =============================================

// Cria um array para armazenar os serviços.
$servicos = [];

// Percorre os registros encontrados.
while ($linha = mysqli_fetch_assoc($resultado)) {

    // Adiciona cada registro ao array.
    $servicos[] = $linha;
}

// Fecha a consulta preparada.
mysqli_stmt_close($stmt);

// Recupera o nome do usuário conectado.
$nomeUsuario = htmlspecialchars(
    $_SESSION['usuario_nome'] ?? 'Usuário',
    ENT_QUOTES,
    'UTF-8'
);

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

    <!-- Informações do usuário conectado -->
    <p>
        Bem-vindo, <?php echo $nomeUsuario; ?>!

        <a href="sair.php">Sair</a>
    </p>

    <hr>

    <h2>Lista de serviços</h2>


    <!-- =======================================
         6. FORMULÁRIO DE PESQUISA
    ======================================== -->

    <form action="servico_listar.php" method="GET">

        <label for="busca">Pesquisar serviço:</label>

        <input
            type="text"
            name="busca"
            id="busca"
            placeholder="Digite o nome do serviço"
            value="<?php echo htmlspecialchars($busca, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <button type="submit">Buscar</button>

        <a href="servico_listar.php">Limpar busca</a>

    </form>

    <br>


    <!-- Botão para cadastrar um novo serviço -->
    <a href="servico_form.php">Novo serviço</a>

    <br><br>


    <!-- =======================================
         7. LISTAGEM DOS SERVIÇOS
    ======================================== -->

    <?php if (count($servicos) > 0): ?>

        <table border="1" cellpadding="10">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Preço</th>
                    <th>Categoria</th>
                    <th>Data de cadastro</th>
                    <th>Ações</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($servicos as $servico): ?>

                    <tr>

                        <td>
                            <?php echo (int) $servico['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $servico['nome'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </td>

                        <td>
                            R$ <?php echo number_format(
                                (float) $servico['preco'],
                                2,
                                ',',
                                '.'
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $servico['categoria'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </td>

                        <td>
                            <?php echo date(
                                'd/m/Y',
                                strtotime($servico['data_cadastro'])
                            ); ?>
                        </td>

                        <td>

                            <!-- Link para editar o serviço -->
                            <a href="servico_form.php?id=<?php echo (int) $servico['id']; ?>">
                                Editar
                            </a>

                            <!-- Formulário para inativar -->
                            <form
                                action="servico_inativar.php"
                                method="POST"
                                onsubmit="return confirm('Deseja realmente inativar este serviço?');"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?php echo (int) $servico['id']; ?>"
                                >

                                <button type="submit">
                                    Inativar
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>


    <!-- =======================================
         8. MENSAGENS QUANDO NÃO HÁ RESULTADOS
    ======================================== -->

    <?php else: ?>

        <?php if ($busca !== ''): ?>

            <p>Nenhum serviço encontrado para essa busca.</p>

        <?php else: ?>

            <p>Nenhum serviço cadastrado ainda.</p>

        <?php endif; ?>

    <?php endif; ?>

</body>

</html>
