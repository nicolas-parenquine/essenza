<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Essenza</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <!-- Cabeçalho -->
    <div id="header"></div>

    <!-- Conteúdo principal -->
    <main class="container main-content">
        <section class="left">
            <h1>Transforme seu ambiente com aromas que encantam</h1>
            <p>Aromatizadores para cada momento de sua vida.</p>
            <a href="index.php" class="cta-button">IR PARA A PÁGINA INICIAL</a>
        </section>

        <section class="right">
            <div class="login-box">
                <h2>Entrar</h2>
                <p>Acesse sua conta para acompanhar pedidos e novidades.</p>
                <form method="POST">
                    <label for="email">E-mail</label><br />
                    <input type="email" name="email" id="email" />

                    <label for="senha"><br />Senha</label><br />
                    <input type="password" name="senha" id="senha" />

                    <button type="submit" class="login-btn">Entrar</button>

                    <div class="extra-options">
                        <a href="criarConta.php">Criar nova conta</a>
                    </div>
                </form>
            </div>
        </section>
    </main>

<?php
if ($_POST) {
    include "util.php";
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $conn = conecta();
    session_start();

        $select = $conn->prepare("SELECT nome, senha, admin FROM usuario WHERE email=:email");
        $select->bindParam(":email", $email);
        $select->execute();
        $linha = $select->fetch();

        if ($linha && password_verify($senha, $linha['senha'])) {
            $_SESSION['statusConectado'] = true;
            $_SESSION['admin'] = $linha['admin'];
            $_SESSION['login'] = $linha['nome'];
            header("Location: index.php");
            exit;
        } else {
            $_SESSION['statusConectado'] = false;
            $_SESSION['admin'] = false;
            $_SESSION['login'] = "";
            $_SESSION['erro'] = "Email ou senha incorreta!";
            header("Location: login.php");
            exit;
        }
    }
?>

    <!-- Rodapé -->
    <div id="rodape"></div>

    <!-- Script para carregar o cabeçalho e rodapé -->
    <script>
        fetch('header.php')
            .then(response => {
                if (!response.ok) throw new Error('Erro ao carregar o cabeçalho');
                return response.text();
            })
            .then(data => {
                document.getElementById('header').innerHTML = data;
            })
            .catch(error => console.error(error));

        fetch('rodape.php')
            .then(response => {
                if (!response.ok) throw new Error('Erro ao carregar o rodapé');
                return response.text();
            })
            .then(data => {
                document.getElementById('rodape').innerHTML = data;
            })
            .catch(error => console.error(error));
    </script>
</body>

</html>