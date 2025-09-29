<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="contato.css">
    <title>Contato</title>
</head>

<body>
    <!-- Header -->
    <div id="cabecalho"></div>

    <!-- Main Content -->
    <main>
        <section class="hero">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title">Entre em contato conosco</h1>

                    <div class="container">
                        <div class="products-grid">

                            <div class="product-card">
                                <h2>Endereço Físico</h2>
                                <h3>Av. Nações Unidas, 58-50 - Nucleo Res. Pres. Geisel, Bauru - SP, 17033-260</h3>
                                <h3><a href="https://maps.app.goo.gl/tGwNGu9HpGPVSVRB7" target="_blank"
                                        class="nav-link"><u>Ver no Google Maps</u></a></h3>
                                <img src="maps.png" alt="Foto MAPS" class="product-image">
                            </div>

                            <div class="product-card">
                                <h2>Nossa Rede Social</h2>
                                <h3><a href="https://www.instagram.com/essenza.ltda" target="_blank"
                                        class="nav-link"><u>Instagram</u></a></h3>
                                <img src="insta.png" alt="Foto instagram" class="product-image">
                            </div>

                            <div class="product-card">
                                <h2>Horário de Atendimento</h2>
                                <h3>Manhã: 08:00 - 12:00</br> Noite: 19:00 - 22:00</h3>
                                <img src="horario_atend.png" alt="Foto Telefone" class="product-image">
                            </div>

                            <div class="product-card">
                                <h2>Telefone de Contato</h2>
                                <h3><a href="https://wa.me/5514" target="_blank" class="nav-link"><u>Número do
                                            whatsapp</u></a></h3>
                                <img src="watts.jpg" alt="Foto whatsapp" class="product-image">
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <div id="rodape"></div>

    <!-- Script para carregar header e footer -->
    <script>
        fetch('cabecalho.php')
            .then(res => res.text())
            .then(data => {
                document.getElementById('cabecalho').innerHTML = data;
            })
            .catch(err => console.error('Erro ao carregar cabeçalho:', err));

        fetch('rodape.php')
            .then(res => res.text())
            .then(data => {
                document.getElementById('rodape').innerHTML = data;
            })
            .catch(err => console.error('Erro ao carregar rodapé:', err));
    </script>
</body>

</html>