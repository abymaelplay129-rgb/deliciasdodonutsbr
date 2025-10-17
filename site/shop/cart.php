<?php
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Carrinho</title>
  <link rel="shortcut icon" type="image/jpg" href="https://raw.githubusercontent.com/Leticiabatista01/imgs/refs/heads/main/LOGO%20DONUTS.png" />
  <link rel="stylesheet" href="../css/cart.css" />
</head>
<body>
  <div class="cart-wrapper">
    <div class="cart-header">
      <a class="voltar" href="./index.html" title="Voltar">
        <span class="chevron-left" aria-hidden="true"></span>
        VOLTAR
      </a>
      <img class="cart-logo" src="https://raw.githubusercontent.com/Leticiabatista01/imgs/refs/heads/main/LOGO%20DONUTS.png" alt="Casa do Donuts" />
      <h1>Carrinho</h1>
    </div>

    <main class="cart-main">
      <section class="cart-empty" id="cartEmpty">
        <h2>Seu carrinho está vazio.</h2>
      </section>
     
      <section class="cart-list" id="cartItems">
        <!-- Itens do carrinho renderizados via JS -->
      </section>

      <div class="cart-actions" id="cartActions" style="display:none;">
        <button id="clearCart" class="btn secondary" type="button">Esvaziar carrinho</button>
      </div>

      <section class="upsell">
        <h3>Leve também:</h3>
        <div class="grid-upsell">
          <a class="upsell-card" href="../products/prod-compre-3-leve-4.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/dtzNfKsS/Compre-3-e-Leve-4-Donuts.webp" width="110" height="110" loading="lazy" alt="Compre 3 e Leve 4 Donuts" />
            </div>
            <div class="texto">
              <h4>Compre 3 e Leve 4 Donuts</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 54,00</span> por</div>
              <span class="preco">R$ 24,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-do-amor.php">
            <div class="fotoProduto">
              <img src="https://raw.githubusercontent.com/Leticiabatista01/order/refs/heads/main/donuts do amor 2.webp" width="110" height="110" loading="lazy" alt="Donuts do Amor" />
            </div>
            <div class="texto">
              <h4>Donuts do Amor</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-pistache.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/J4K89qYk/Donuts-Pistache.webp" width="110" height="110" loading="lazy" alt="Donuts Pistache" />
            </div>
            <div class="texto">
              <h4>Donuts Pistache</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-kit-kat.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/28vm2Zgs/Donuts-Kit-Kat.webp" width="110" height="110" loading="lazy" alt="Donuts Kit Kat" />
            </div>
            <div class="texto">
              <h4>Donuts Kit Kat</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-ferrero-rocher.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/9fLLGLbc/Donuts-Ferrero-Rocher.webp" width="110" height="110" loading="lazy" alt="Donuts Ferrero Rocher" />
            </div>
            <div class="texto">
              <h4>Donuts Ferrero Rocher</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-kinder-bueno.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/4x9G2hqC/Donuts-Kinder-Bueno.webp" width="110" height="110" loading="lazy" alt="Donuts Kinder Bueno" />
            </div>
            <div class="texto">
              <h4>Donuts Kinder Bueno</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-ninho.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/d0g4HLbf/Donuts-Ninho.webp" width="110" height="110" loading="lazy" alt="Donuts Ninho" />
            </div>
            <div class="texto">
              <h4>Donuts Ninho</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-ninho-com-nutella.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/8PGngf7Q/Donuts-Ninho-com-Nutella.webp" width="110" height="110" loading="lazy" alt="Donuts Ninho com Nutella" />
            </div>
            <div class="texto">
              <h4>Donuts Ninho com Nutella</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-oreo.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/VLz4Vyhz/Donuts-Oreo.webp" width="110" height="110" loading="lazy" alt="Donuts Oreo" />
            </div>
            <div class="texto">
              <h4>Donuts Oreo</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-ouro-branco.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/PJsVxPKD/Donuts-Ouro-Branco.webp" width="110" height="110" loading="lazy" alt="Donuts Ouro Branco" />
            </div>
            <div class="texto">
              <h4>Donuts Ouro Branco</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-ovomaltine.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/RVhpZLVf/Donuts-Ovomaltine.webp" width="110" height="110" loading="lazy" alt="Donuts Ovomaltine" />
            </div>
            <div class="texto">
              <h4>Donuts Ovomaltine</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-homer-com-nutella.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/xjzPCfwf/Donuts-Homer-com-Nutella.webp" width="110" height="110" loading="lazy" alt="Donuts Homer com Nutella" />
            </div>
            <div class="texto">
              <h4>Donuts Homer com Nutella</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>

          <a class="upsell-card" href="../products/prod-donuts-brigadeiro-recheio.php">
            <div class="fotoProduto">
              <img src="https://i.postimg.cc/mDh1Hkcd/Donuts-Brigadeiro-c-Recheio-de-Brigadeiro.webp" width="110" height="110" loading="lazy" alt="Donuts Brigadeiro c/ Recheio de Brigadeiro" />
            </div>
            <div class="texto">
              <h4>Donuts Brigadeiro c/ Recheio de Brigadeiro</h4>
              <span class="tag">Frete Grátis</span>
              <div class="depor">de <span class="precoPromocao">R$ 29,00</span> por</div>
              <span class="preco">R$ 14,90</span>
            </div>
          </a>
        </div>
      </section>

      <footer class="cart-footer">
        <div class="terms">
          <a href="https://casadodonutsbr.com/shop/6859c7f5cca9634b9a152f6d/terms" target="_blank" rel="noopener noreferrer">Termos de Uso</a>
          <span> | </span>
          <a href="https://casadodonutsbr.com/shop/6859c7f5cca9634b9a152f6d/terms" target="_blank" rel="noopener noreferrer">Política de Privacidade</a>
        </div>
      </footer>
    </main>
  </div>

  <!-- Fixed footer with total and checkout button -->
  <div class="cart-fixed-footer" id="cartFixedFooter">
    <div class="inner">
      <div class="total-display">
        <span class="total-label">Total:</span>
        <span id="cartFixedTotal">R$ 0,00</span>
      </div>
      <button id="proceedCheckout" class="btn primary" type="button">Finalizar pedido</button>
    </div>
  </div>

  <!-- PIX Modal -->
  <div class="pix-modal" id="pixModal">
    <div class="pix-overlay" id="pixOverlay"></div>
    <div class="pix-container">
      <button class="pix-close" id="pixClose" aria-label="Fechar">×</button>
      <h2>Pagamento PIX</h2>

      <div class="pix-step" id="pixForm">
        <p>Preencha seus dados e gere o PIX.</p>
        <div class="pix-form-grid">
          <label>
            Nome
            <input type="text" id="checkoutName" placeholder="Seu nome" />
          </label>
          <label>
            E-mail
            <input type="email" id="checkoutEmail" placeholder="Seu e-mail" />
          </label>
          <label>
            Documento (CPF/CNPJ)
            <input type="text" id="checkoutDocument" placeholder="Somente números" />
          </label>
          <label>
            Telefone
            <input type="tel" id="checkoutPhone" placeholder="(11) 99999-9999" />
          </label>
        </div>
        <div class="pix-actions">
          <button class="btn primary" id="pixGenerate" type="button">Gerar PIX</button>
        </div>
      </div>

      <div class="pix-step" id="pixPayment" style="display:none;">
        <div class="pix-amount">Total: <strong id="pixAmount">R$ 0,00</strong></div>
        <div class="pix-qr" id="pixQr"></div>
        <label class="pix-code">
          Código Copia e Cola
          <textarea id="pixCode" rows="3" readonly></textarea>
        </label>
        <div class="pix-actions">
          <button class="btn secondary" id="pixCopy" type="button">Copiar código</button>
        </div>
        <div class="pix-status" id="pixStatus">Aguardando pagamento...</div>
      </div>
    </div>
  </div>

  <script src="../js/cart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <script src="../js/checkout.js"></script>
</body>
</html>
