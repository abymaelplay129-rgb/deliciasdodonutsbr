(function(){
  const API_BASE = '../api/payments/streetpay';
  let pollTimer = null;
  let currentSaleId = null;

  function getCartItems(){
    try { return JSON.parse(localStorage.getItem('cartItems') || '[]'); } catch (e){ return []; }
  }
  function currency(n){ return (Number(n)||0).toLocaleString('pt-BR',{style:'currency',currency:'BRL'}); }

  function closeModal(){
    const modal = document.getElementById('pixModal');
    if (modal){ modal.classList.remove('active'); }
    if (pollTimer){ clearInterval(pollTimer); pollTimer = null; }
    currentSaleId = null;
  }

  function showModalStep(step){
    const modal = document.getElementById('pixModal');
    if (!modal) return;
    modal.classList.add('active');
    const form = document.getElementById('pixForm');
    const pay = document.getElementById('pixPayment');
    if (step === 'form'){
      form.style.display = 'block';
      pay.style.display = 'none';
    } else {
      form.style.display = 'none';
      pay.style.display = 'block';
    }
  }

  async function createSale(payload){
    const resp = await fetch(`${API_BASE}/create_sale.php`,{
      method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload)
    });
    if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
    return await resp.json();
  }
  async function getSaleStatus(id){
    const resp = await fetch(`${API_BASE}/get_sale.php?id=${encodeURIComponent(id)}`);
    if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
    return await resp.json();
  }

  function renderPix(result){
    const copy = result.copy_paste || '';
    const amountCents = result.amount || 0;
    const amount = amountCents/100.0;

    const codeEl = document.getElementById('pixCode');
    const amountEl = document.getElementById('pixAmount');
    const qrBox = document.getElementById('pixQr');

    if (amountEl) amountEl.textContent = currency(amount);
    if (codeEl) codeEl.value = copy;

    // Render QR
    qrBox.innerHTML = '';
    if (result.qr_code_base64) {
      const img = document.createElement('img');
      img.src = `data:image/png;base64,${result.qr_code_base64}`;
      img.alt = 'QR Code PIX';
      img.style.maxWidth = '220px';
      img.style.borderRadius = '12px';
      qrBox.appendChild(img);
    } else if (window.QRCode) {
      // qrcodejs
      new QRCode(qrBox, {
        text: copy,
        width: 220,
        height: 220,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.M
      });
    } else {
      qrBox.textContent = 'QR Code indisponível. Use o código Copia e Cola abaixo.';
    }
  }

  function startPolling(){
    const statusEl = document.getElementById('pixStatus');
    if (pollTimer) clearInterval(pollTimer);
    pollTimer = setInterval(async ()=>{
      try {
        if (!currentSaleId) return;
        const s = await getSaleStatus(currentSaleId);
        const status = (s && s.status) ? s.status : 'unknown';
        if (statusEl) statusEl.textContent = `Status: ${status}`;
        if (status.toLowerCase() === 'paid' || status.toLowerCase() === 'approved'){
          clearInterval(pollTimer);
          pollTimer = null;
          // sucesso
          if (statusEl) statusEl.textContent = 'Pagamento confirmado!';
          
          // Salvar informações do pedido para a página de sucesso
          localStorage.setItem('streetpay_sale_id', currentSaleId);
          if (s && s.amount) {
            localStorage.setItem('streetpay_amount', s.amount);
          }
          
          // Redirecionar para página de sucesso
          setTimeout(()=>{
            closeModal();
            window.location.href = 'sucesso.html';
          }, 1200);
        }
      } catch(e){ /* ignore temporary errors */ }
    }, 3000);
  }

  function bindModal(){
    const btnClose = document.getElementById('pixClose');
    if (btnClose){ btnClose.addEventListener('click', closeModal); }
    const overlay = document.getElementById('pixOverlay');
    if (overlay){ overlay.addEventListener('click', closeModal); }

    document.addEventListener('keydown', function(e){
      if (e.key === 'Escape') closeModal();
    });

    const btnCopy = document.getElementById('pixCopy');
    if (btnCopy){
      btnCopy.addEventListener('click', ()=>{
        const code = document.getElementById('pixCode');
        if (code){
          code.select();
          code.setSelectionRange(0, 99999);
          document.execCommand('copy');
          btnCopy.textContent = 'Copiado!';
          setTimeout(()=>{ btnCopy.textContent = 'Copiar código'; }, 1200);
        }
      });
    }

    const btnGenerate = document.getElementById('pixGenerate');
    if (btnGenerate){
      btnGenerate.addEventListener('click', async ()=>{
        const items = getCartItems();
        if (!items.length){
          alert('Seu carrinho está vazio.');
          return;
        }
        // coletar dados do cliente (opcional)
        const name = (document.getElementById('checkoutName')||{}).value || '';
        const email = (document.getElementById('checkoutEmail')||{}).value || '';
        const documentId = (document.getElementById('checkoutDocument')||{}).value || '';
        const phone = (document.getElementById('checkoutPhone')||{}).value || '';

        // montar payload
        const payload = {
          items: items.map(x=>({ name: x.name, price: x.price, qty: x.qty||1 })),
          customer: { name, email, document: documentId, phone }
        };

        btnGenerate.disabled = true; btnGenerate.textContent = 'Gerando PIX...';
        try {
          const result = await createSale(payload);
          if (!result || !result.success){ throw new Error(result && result.error ? result.error : 'Erro ao criar venda'); }
          currentSaleId = result.sale_id;
          renderPix(result);
          showModalStep('pix');
          document.getElementById('pixStatus').textContent = 'Aguardando pagamento...';
          startPolling();
        } catch(e){
          alert('Erro ao criar PIX: ' + e.message);
        } finally {
          btnGenerate.disabled = false; btnGenerate.textContent = 'Gerar PIX';
        }
      });
    }
  }

  window.startPixCheckout = function(){
    showModalStep('form');
  };

  document.addEventListener('DOMContentLoaded', bindModal);
})();
