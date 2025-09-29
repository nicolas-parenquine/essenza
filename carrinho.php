<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essenza</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="carrinho.css">
</head>


<body>
    <!-- Header -->
    <div id="cabecalho"></div>

    <main>
        <div class="cart-page-container">
            <div class="cart-card">
                <div class="logo-section">
                    <img src="essenza-logo.png" alt="Aroma Logo" class="aroma-logo">
                    <span>ESSENZA</span>
                </div>

                <h1>Carrinho de compras</h1>
                <table>
                <div class="cart-header">
                    <td><span class="product-column">Produto</span></td>
                    <td><span class="price-column">Preço</span></td>
                </div>   

                

                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="https://i.pinimg.com/1200x/28/c4/45/28c445ef8a7b87b24ab65fff2a74e519.jpg"
                                    alt="Aromatizador Clássico" class="product-thumbnail">
                                <span>Aromatizador Clássico</span>
                            </div>
                        </td>
                        <td><span class="item-price">R$12,00</span></td>
                        <td> Inserir </td>
                        <td>Excluir</td>
                    </tr>

                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="https://i.pinimg.com/1200x/28/c4/45/28c445ef8a7b87b24ab65fff2a74e519.jpg" alt="Aroma1"
                                    class="product-thumbnail">
                                <span>Aroma1</span>
                            </div>
                        </td>
                        <td><span class="item-price">R$12,00</span></td>
                        <td> Inserir </td>
                        <td>Excluir</td>
                    </tr>
                
                </table>




                <div class="cart-total">
                    <span>Total: R$24,00</span>
                </div>

                <button class="checkout-button">Finalizar compra</button>


                <div class="voltar">
                    <a href="index.php" class="link-verde">Voltar para página inicial</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Aqui vai o rodapé carregado -->
    <div id="rodape"></div>

    <!-- Script - carregar header e footer -->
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