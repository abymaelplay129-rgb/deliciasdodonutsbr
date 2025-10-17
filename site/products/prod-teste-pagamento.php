
<html class="fontawesome-i2svg-active fontawesome-i2svg-complete">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

  <link rel="stylesheet" href="prod1/prod1.css">

  <script src="./Faça seu pedido!_files/24486925257642408" async></script>
  <script src="./Faça seu pedido!_files/4168419910141229" async></script>
  <script src="./Faça seu pedido!_files/4149022745422137" async></script>
  <script async src="./Faça seu pedido!_files/fbevents.js.download"></script>
  <script src="./Faça seu pedido!_files/latest.js.download" data-utmify-prevent-xcod-sck
    data-utmify-prevent-subids async defer></script>

  <script>
    document.addEventListener("DOMContentLoaded", async function () {
      async function sendRequestToAPI({ endpoint, method, body }) {
        try {
          const response = await fetch(endpoint, {
            method,
            headers: { "Content-Type": "application/json" },
            body: body != null ? JSON.stringify(body) : null,
          });
          const data = await response.json();
          return { error: false, success: true, result: data };
        } catch (error) {
          return { error: true, success: false, result: error };
        }
      }

      let user_id;
      if (localStorage.getItem("lead_user_id")) {
        user_id = localStorage.getItem("lead_user_id");
      } else {
        user_id = `${Math.floor(Math.random() * 99999)}-${Math.floor(Math.random() * 99999)}`;
        localStorage.setItem("lead_user_id", user_id);
      }

      try {
        await sendRequestToAPI({
          endpoint: "/api/shop/6859c7f5cca9634b9a152f6d/active-users/new-user",
          method: "POST",
          body: { user_id, href: window.location.href },
        });

        setInterval(async () => {
          await sendRequestToAPI({
            endpoint: "/api/shop/6859c7f5cca9634b9a152f6d/active-users/update-user",
            method: "POST",
            body: { user_id, href: window.location.href },
          });
        }, 10000);

        window.addEventListener("pagehide", () => {
          const body = JSON.stringify({ user_id, href: window.location.href });
          const blob = new Blob([body], { type: "application/json" });
          navigator.sendBeacon(`/api/shop/6859c7f5cca9634b9a152f6d/blob/active-users/end-user`, blob);
        });
      } catch (error) {}
    });
  </script>

  <style>
    body { background-color: #ffffff !important; }
  </style>

  <meta name="google" content="notranslate">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" type="image/jpg" href="https://raw.githubusercontent.com/Leticiabatista01/imgs/refs/heads/main/LOGO%20DONUTS.png">
  <title>🧪 TESTE DE PAGAMENTO - R$ 1,00</title>
  <link type="text/css" href="./Faça seu pedido!_files/delivry.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.css" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" referrerpolicy="no-referrer">

  <style type="text/css">
    h1, h2 { color: #ff6b6b; }
    header#topo .cover { background-color: #ff6b6b; }
    header#topo .info h1 { color: #ff6b6b; }
    header#topo .info .icones a { color: #ff6b6b; border-color: #ff6b6b; }
    header#topo .cover .logo { background: #ff6b6b; }
    header#topo #menuCategorias { background: #ff6b6b; }
    header#topo .categorias a { border-top-color: #ff6b6b; }
    footer { background: #ff6b6b; }
    footer#carrinho .container .icone span { color: #ff6b6b; }
    .btn, a.voltar, .btnSair, .btnFidelidade, .btnGoogle, .btnEmail, .btnSemCadastro { background: #ff6b6b; }
    .qtdeProduto i:hover { color: #ff6b6b; }
    .lista .item .col .nomeProduto { color: #ff6b6b; }
    main#lista .produtos .item a:hover { border: 2px solid #ff6b6b; }
    #pedido .entrega .radio label input[type="radio"]:checked, #pedido .entrega .radio label:hover { background: #ff6b6b; }
    #pedido .pagamentos input[type="radio"]:checked+label::before,
    #detalhesProduto .info2 .opcoes input[type="checkbox"]:checked+label::before,
    #pedido .trocarPontos input[type="checkbox"]:checked+label::before { background-color: #ff6b6b; border: 2px solid #ff6b6b; }
    .selecionado { border: 2px solid #ff6b6b; }
    #meuCarrinho button.fechar, #rastreamento .registro span.passou { background: #ff6b6b; }
    span.estoque i { color: #ff6b6b; }
  </style>

  <meta name="theme-color" content="#ff6b6b">
  <meta name="apple-mobile-web-app-capacity" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar" content="#ff6b6b">
  <meta name="apple-mobile-web-app-status-bar-style" content="#ff6b6b">
  <meta name="apple-mobile-web-app-title" content="Casa Do Donuts">
  <script src="./Faça seu pedido!_files/sweetalert2@11"></script>
 
  <link rel="stylesheet" href="prod1/prod1_.css">
  
  <link rel="stylesheet" href="./Faça seu pedido!_files/icon">
 
  <link rel="stylesheet" href="../css/vendor/notistack-goober.css">
  <link rel="stylesheet" href="../css/product.css">
  
  </head>

  <body>
  <div id="opacidade" class="fechar"></div>
  <div>
    <div class="container containerFinalizar">
      <a class="voltar" href="../shop/index.html" title="Voltar"><i data-fa-i2svg=""><svg class="svg-inline--fa fa-chevron-left" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-left" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" data-fa-i2svg=""><path fill="currentColor" d="M224 480c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25l192-192c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25L77.25 256l169.4 169.4c12.5 12.5 12.5 32.75 0 45.25C240.4 476.9 232.2 480 224 480z"></path></svg></i> VOLTAR</a>
      <div id="detalhesProduto">
        <div class="info1" style="flex-direction: column;">
          <div class="somarAoPreco" style="display: none">s</div>
          <div class="fotoProduto">
            <figure>
              <img src="https://i.postimg.cc/dtzNfKsS/Compre-3-e-Leve-4-Donuts.webp" width="300px" height="300px" id="main_image">
            </figure>
          </div>

          <script>
            function setViewImage(url) {
              document.getElementById("main_image").setAttribute("src", url);
            }
          </script>

          <div class="descricao">
            <h3 style="color: #ff6b6b;">🧪 TESTE DE PAGAMENTO</h3>
            <div style="background: #ff6b6b; color: white; padding: 8px; border-radius: 8px; margin: 10px 0; font-weight: bold; text-align: center;">
              ⚠️ PRODUTO APENAS PARA TESTE DO SISTEMA
            </div>
            <br>
            <span class="preco" style="color: #ff6b6b; font-size: 32px; font-weight: bold;">R$&nbsp;1,00<span style="display:none">1.00</span></span>
            <span class="estoque"><i data-fa-i2svg=""><svg class="svg-inline--fa fa-circle-down" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M256 512c141.4 0 256-114.6 256-256s-114.6-256-256-256C114.6 0 0 114.6 0 256S114.6 512 256 512zM129.2 265.9C131.7 259.9 137.5 256 144 256h64V160c0-17.67 14.33-32 32-32h32c17.67 0 32 14.33 32 32v96h64c6.469 0 12.31 3.891 14.78 9.875c2.484 5.984 1.109 12.86-3.469 17.44l-112 112c-6.248 6.248-16.38 6.248-22.62 0l-112-112C128.1 278.7 126.7 271.9 129.2 265.9z"></path></svg></i> apenas <span id="disponiveis">999</span> disponíveis</span>
            <span></span>
            <script>
              const disponiveis = document.getElementById("disponiveis");
              const id = "Teste Pagamento";
              if (localStorage.getItem(id)) {
                disponiveis.innerHTML = localStorage.getItem(id);
              } else {
                disponiveis.innerHTML = 999;
                localStorage.setItem(id, 999);
              }
            </script>
          </div>
        </div>

        <div class="specifications">
          <div class="specifications-title"><h3>Descrição</h3></div>
          <div class="specifications-content">
            <p style="background: #fff5f5; padding: 15px; border-radius: 8px; border-left: 4px solid #ff6b6b;">
              <strong>🧪 Este é um produto de teste!</strong><br><br>
              Use este produto para testar o fluxo completo de pagamento PIX no valor de apenas R$ 1,00.<br><br>
              ✅ Ideal para validar a integração com o gateway de pagamento<br>
              ✅ Testa todo o fluxo: carrinho → checkout → PIX → confirmação<br>
              ✅ Valor mínimo para facilitar os testes<br><br>
              <em>Após o pagamento, você será redirecionado para a página de sucesso.</em>
            </p>
          </div>
        </div>

        <div class="info2">
          <?php include __DIR__ . '/components/info2_content.php'; ?>
        </div>

        <div class="overlay"></div>
        <div class="imagem-ampliada">
          <img src="./Faça seu pedido!_files/saved_resource" alt="">
          <button class="fechar"><i data-fa-i2svg=""><svg class="svg-inline--fa fa-xmark" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="xmark" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" data-fa-i2svg=""><path fill="currentColor" d="M310.6 361.4c12.5 12.5 12.5 32.75 0 45.25C304.4 412.9 296.2 416 288 416s-16.38-3.125-22.62-9.375L160 301.3L54.63 406.6C48.38 412.9 40.19 416 32 416S15.63 412.9 9.375 406.6c-12.5-12.5-12.5-32.75 0-45.25l105.4-105.4L9.375 150.6c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L160 210.8l105.4-105.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-105.4 105.4L310.6 361.4z"></path></svg></i></button>
        </div>
        <label for="observacao">Adicionar algum detalhe?</label>
        <input id="observacao" class="observacao" type="text" name="observacao" placeholder="Escreva o detalhe aqui..." maxlength="140">
        <em><span>0</span>/140</em>
      </div>
      <div class="info3">
        <input id="idProduto" type="hidden" name="idProduto" value="99999">
        <div class="qtdeProduto" style="display: none">
          <button class="removerQtde" aria-label="Remover"><i data-fa-i2svg=""><svg class="svg-inline--fa fa-minus" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="minus" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M400 288h-352c-17.69 0-32-14.32-32-32.01s14.31-31.99 32-31.99h352c17.69 0 32 14.3 32 31.99S417.7 288 400 288z"></path></svg></i></button>
          <input class="qtde" type="text" value="1" min="1" max="86" size="3" disabled>
          <button class="adicionarQtde" aria-label="Adicionar"><i data-fa-i2svg=""><svg class="svg-inline--fa fa-plus" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="plus" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M432 256c0 17.69-14.33 32.01-32 32.01H256v144c0 17.69-14.33 31.99-32 31.99s-32-14.3-32-31.99v-144H48c-17.67 0-32-14.32-32-32.01s14.33-31.99 32-31.99H192v-144c0-17.69 14.33-32.01 32-32.01s32 14.32 32 32.01v144h144C417.7 224 432 238.3 432 256z"></path></svg></i></button>
        </div>
        <div id="precoProduto" style="color: #ff6b6b; font-size: 24px; font-weight: bold;">R$&nbsp;1,00</div>
        <span class="precoProduto" style="display: none">1.00</span>
        <button class="btn adicionarProduto" onclick="finalizar()" style="background: #ff6b6b;">Adicionar ao carrinho</button>
        <a href="https://casadodonutsbr.com/product/6859c7f5cca9634b9a152f6d/6872c63ae0e80eef9e899580/6872c72fe0e80eef9e89a308/" id="finalizarPedido" style="display: none"></a>
      </div>
    </div>
  </div>
  <script type="text/javascript" src="./Faça seu pedido!_files/jquery.js.download"></script>
  <script type="text/javascript" src="./Faça seu pedido!_files/deliveryProduto.js.download"></script>
  <script src="./Faça seu pedido!_files/all.js.download" data-auto-replace-svg="nest" defer type="text/javascript"></script>
  <script type="text/javascript" src="./Faça seu pedido!_files/jquery-mask.js.download" defer></script>
  <script src="./Faça seu pedido!_files/sweetalert.min.js.download" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script>
    function finalizar() {
      const productName = "🧪 TESTE DE PAGAMENTO";
      const productPrice = 1.00;
      const productQty = 1;
      const productImage = "https://i.postimg.cc/dtzNfKsS/Compre-3-e-Leve-4-Donuts.webp";
      
      // Adicionar ao carrinho no formato correto
      let cartItems = [];
      try {
        cartItems = JSON.parse(localStorage.getItem('cartItems') || '[]');
      } catch (e) {
        cartItems = [];
      }
      
      // Formato esperado pelo cart.js
      cartItems.push({
        name: productName,
        price: productPrice,
        qty: productQty,
        image: productImage,
        observation: "Produto de teste - R$ 1,00"
      });
      
      localStorage.setItem('cartItems', JSON.stringify(cartItems));
      
      // Atualizar badge do carrinho se a função existir
      if (window.updateCartBadge) {
        window.updateCartBadge();
      }
      
      // Mostrar mensagem de sucesso
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'success',
          title: 'Produto adicionado!',
          text: 'O produto de teste foi adicionado ao carrinho.',
          showCancelButton: true,
          confirmButtonText: 'Ir para o carrinho',
          cancelButtonText: 'Continuar comprando',
          confirmButtonColor: '#ff6b6b'
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = '../shop/cart.php';
          }
        });
      } else {
        alert('Produto adicionado ao carrinho!');
        window.location.href = '../shop/cart.php';
      }
    }
  </script>

</body>
</html>
