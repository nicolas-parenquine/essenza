<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essenza</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="produto.css">
</head>

<body>
    <!-- Header -->
    <div id="cabecalho"></div>

    <main class="product-main-content">
        <div class="product-image-section">
            <img src="https://i.pinimg.com/1200x/3f/47/57/3f4757c90390f6d69fc618e420bcf39f.jpg"
                alt="Aromatizador Clássico" class="product-detail-image">
        </div>
        <div class="product-details-section">
            <h1 class="product-detail-title">Aromatizador Clássico</h1>
            <p class="product-volume">Volume: 250ml</p>
            <p class="product-scent">Cheiro: Lavanda com notas de baunilha</p>
            <p class="product-description">Essência premium que cria um ambiente acolhedor e sofisticado, ideal para
                salas, quartos e escritórios. Seu perfume suave garante frescor contínuo por semanas.</p>
            <p class="product-detail-price">R$12,00</p>
            <a href="carrinho.php">
                <button class="add-to-cart-button">Adicionar ao carrinho</button>
            </a>
            <div class="voltar">
                <a href="index.php" class="link-verde">Voltar para página inicial</a>
            </div>
        </div>
    </main>
    <!-- Aqui vai o rodapé carregado -->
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