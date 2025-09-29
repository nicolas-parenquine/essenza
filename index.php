<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Essenza</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <!-- Header -->
  <div id="cabecalho"></div>

  <main>
    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-content">
        <div class="hero-text">
          <h1 class="hero-title">Transforme seu ambiente com aromas que encantam</h1>
          <p class="hero-subtitle">Aromatizadores premium para cada momento da sua casa</p>
          <section id="contato">
            <a href="#contato" class="cta-button">CONHEÇA NOSSOS PRODUTOS</a>
          </section>
        </div>
        <div class="hero-image">
          <img src="Imagens/imagem_home.png" alt="imagem" class="hero-product" width="100px" height="100px">
        </div>
      </div>
    </section>

    <!-- Products Section -->
    <section class="products">
      <div class="container">
        <h2 class="products-title">Produtos em destaque</h2>
        <div class="products-grid">
          <a href="produto1.php" class="product-link">
            <div class="product-card">
              <img src="Imagens/imagem_home.png"
                alt="Aromatizador Clássico" class="product-image">
              <h3 class="product-name">Aroma1</h3>
              <p class="product-price">R$ 12,00</p>
            </div>
          </a>
          <a href="produto2.php" class="product-link">
            <div class="product-card">
              <img src="Imagens/imagem_home.png"
                alt="Aromatizador Clássico" class="product-image">
              <h3 class="product-name">Aroma2</h3>
              <p class="product-price">R$ 12,00</p>
            </div>
          </a>

          <a href="produto3.php" class="product-link">
            <div class="product-card">
              <img src="Imagens/imagem_home.png" alt="Aroma3"
                class="product-image">
              <h3 class="product-name">Aroma3</h3>
              <p class="product-price">R$ 12,00</p>
            </div>
          </a>
        </div>
      </div>
    </section>
  </main>

 <!-- Aqui vai o rodapé carregadoo -->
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