
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Oficina</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <h1>Sistema Oficina</h1>
    <h2>Entrar</h2>


    <?php if (isset($_GET['erro'])): ?>

    <p style="color: red;">
        Login ou senha incorretos
    </p>

<?php endif; ?>

    <form action="autenticar.php" method="POST">

        <label for="login">Login:</label>
        <input
            type="text"
            id="login"
            name="login"
            required
        >

        <br><br>

        <label for="senha">Senha:</label>
        <input
            type="password"
            id="senha"
            name="senha"
            required
        >

        <br><br>

        <button type="submit">Entrar</button>

    </form>

</body>
</html>
