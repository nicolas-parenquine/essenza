<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essenza</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div id="header"></div>

    <main class="container main-content">
        <section class="left">
            <h1>Transforme seu ambiente com aromas que encantam</h1>
            <p>Aromatizadores para cada momento de sua vida.</p>
            <a href="index.php" class="cta-button">IR PARA A PÁGINA INICIAL</a>
        </section>
        </section>

        <section class="right">
            <div class="login-box">
                <h2>Criar conta</h2>
                <p>Acesse sua conta para acompanhar pedidos e novidades.</p>

                <form method="POST" action="logar.php">

                    <label for="nome">Nome</label><br>
                    <input type="text" name="nome" id="nome" required><br>

                    <label for="email">E-mail</label><br>
                    <input type="email" name="email" id="email" required><br>

                    <label for="telefone"><br>Telefone</label><br>
                    <input type="text" name="telefone" id="telefone" placeholder="(11) 99999-9999" required><br>

                    <label for="senha"><br>Senha</label><br>
                    <input type="password" name="senha" id="senha" required><br><br>

                    <button type="submit" class="login-btn">CRIAR</button>
                </form>
            </div>
        </section>
    </main>

    <div id="rodape"></div>

    <script>
        fetch('header.php')
            .then(res => res.text())
            .then(data => {
                document.getElementById('header').innerHTML = data;
            })
            .catch(err => console.error('Erro ao carregar cabeĆ§alho:', err));

        fetch('rodape.php')
            .then(res => res.text())
            .then(data => {
                document.getElementById('rodape').innerHTML = data;
            })
            .catch(err => console.error('Erro ao carregar rodapĆ©:', err));
    </script>

</body>

</html>