<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sobre a Essenza</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="carrosel.css" />
    <link href="https://fonts.googleapis.com/css2?family=PT+Serif&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Cabeçalho será carregado dinamicamente -->
    <header id="cabecalho"></header>

    <main class="main-content">
        <div class="carousel-container">
            <div class="carousel-track">

                <!-- Slide 1 -->
                <div class="carousel-slide">
                    <section>
                        <h1 class="hero-title">Sobre a Empresa</h1>
                        <p>A Essenza foi criada com um objetivo educacional, como parte do projeto do curso Técnico em
                            Informática e Gestão de Negócios.</p>
                        <p>Criamos essências combinando tecnologia, praticidade e foco no cliente.</p>
                        <p>Mais do que fragrâncias, entregamos experiências que conectam você à sua essência.</p>
                        <p>Obrigado por comprar conosco!</p>
                    </section>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-slide active">
                    <section>
                        <h1 class="hero-title">Quem nós somos?</h1>
                        <p>Somos membros da empresa Essenza, criada no Colégio Técnico Industrial de Bauru:</p>
                        <ul>
                            <li>Ana Laura Fernandes Fontana</li>
                            <li>Ana Lívia Simões Soares</li>
                            <li>Davi Barrach Zabalia</li>
                            <li>Eloah Maria da Silva</li>
                            <li>Matheus Marmol da Silva</li>
                            <li>Nicolas Fernandes Parenquine</li>
                        </ul>
                    </section>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-slide">
                    <section>
                        <h1 class="hero-title">Curiosidades</h1>
                        <p>
                            • "Essenza" vem da palavra italiana para essência, simbolizando autenticidade.<br>
                            • Cada produto conta uma história através de design e materiais.<br>
                            • Usamos fornecedores sustentáveis.<br>
                            • O site foi pensado para uma navegação intuitiva.<br>
                            • Antes de lançar produtos, pesquisamos tendências e colocamos nossa essência.
                        </p>
                    </section>
                </div>

                    <!-- Slide 4 -->
                <div class="carousel-slide">
                        <section>
                            <h1 class="hero-title">Missão da empresa</h1>
                            <p>
                                Oferecer essências de excelência que promovam o bem-estar, desenvolvendo produtos aromáticos acessíveis e sustentáveis, capazes de encantar os sentidos e atender às mais diversas necessidades do mercado.
                            </p>
                        </section>
                </div>

                
             <!-- Slide 5 -->
             <div class="carousel-slide">
                    <section>
                        <h1 class="hero-title">Visão da empresa</h1>
                        <p>
                            Ser reconhecida como referência em essências de alta qualidade, conquistando a preferência e fidelidade dos consumidores por meio de experiências olfativas únicas. Tornar-se uma marca que inspira bem-estar, sofisticação e conexão emocional em cada aroma, promovendo uma vida mais sensorial e harmoniosa.
                        </p>
                    </section>
            </div>

             <!-- Slide 6 -->
             <div class="carousel-slide">
                    <section>
                        <h1 class="hero-title">Valores da empresa</h1>
                        <p>
                            • Honestidade;<br>
                            • Experiência sensorial;<br>
                            • Qualidade;<br>
                            • Bom relacionamento com o cliente;<br>
                            • Inovação.<br>
                        </p>
                    </section>
            </div>

            </div>

            <!-- Botões do carrossel -->
            <button class="carousel-button prev">←</button>
            <button class="carousel-button next">→</button>
        </div>
    </main>

    <!-- Rodapé será carregado dinamicamente -->
    <footer id="rodape"></footer>

    <!-- Scripts no fim para melhor performance -->
    <script src="carrossel.js" defer></script>
    <script>
        // Carrega cabeçalho e rodapé dinamicamente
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