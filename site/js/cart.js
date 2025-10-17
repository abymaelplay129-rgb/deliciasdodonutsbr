(function(){
  const STORAGE_KEY = 'cartItems';

  function getItems(){
    try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); } catch(e){ return []; }
  }
  function setItems(items){
    localStorage.setItem(STORAGE_KEY, JSON.stringify(items||[]));
  }
  function currency(n){
    if (isNaN(n)) n = 0;
    return n.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
  }

  function updateQty(index, delta){
    const items = getItems();
    if (!items[index]) return;
    const newQty = Math.max(1, (items[index].qty || 1) + delta);
    items[index].qty = newQty;
    setItems(items);
    render();
    if (window.updateCartBadge) window.updateCartBadge();
  }

  function removeItem(index){
    const items = getItems();
    items.splice(index, 1);
    setItems(items);
    render();
    if (window.updateCartBadge) window.updateCartBadge();
  }

  function render(){
    const listEl = document.getElementById('cartItems');
    const emptyEl = document.getElementById('cartEmpty');
    const actionsEl = document.getElementById('cartActions');
    const fixedFooter = document.getElementById('cartFixedFooter');
    const fixedTotal = document.getElementById('cartFixedTotal');

    if (!listEl || !emptyEl) return;

    const items = getItems();

    // empty state
    if (!items.length){
      listEl.innerHTML = '';
      emptyEl.style.display = 'block';
      if (actionsEl) actionsEl.style.display = 'none';
      if (fixedFooter) fixedFooter.classList.remove('active');
      return;
    }

    emptyEl.style.display = 'none';
    if (actionsEl) actionsEl.style.display = 'flex';
    if (fixedFooter) fixedFooter.classList.add('active');

    let html = '';
    let subtotal = 0;
    items.forEach((it, idx)=>{
      const price = Number(it.price)||0;
      const qty = Number(it.qty)||1;
      const line = price * qty;
      subtotal += line;
      const obs = it.observation ? `<div class="obs">${it.observation}</div>` : '';
      html += `
        <div class="cart-item" data-index="${idx}">
          <div class="thumb"><img src="${(it.image||'').replace(/"/g,'&quot;')}" alt="${(it.name||'').replace(/"/g,'&quot;')}"/></div>
          <div class="info">
            <div class="name">${it.name||''}</div>
            <div class="price">${currency(price)}</div>
            ${obs}
            <div class="qty-controls">
              <button class="qty-btn qty-minus" data-index="${idx}" aria-label="Diminuir">−</button>
              <span class="qty-value">${qty}</span>
              <button class="qty-btn qty-plus" data-index="${idx}" aria-label="Aumentar">+</button>
            </div>
          </div>
          <button class="remove" data-index="${idx}" aria-label="Remover">×</button>
        </div>`;
    });
    listEl.innerHTML = html;

    if (fixedTotal) fixedTotal.textContent = currency(subtotal);

    // bind qty controls
    listEl.querySelectorAll('.qty-minus').forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        const index = Number(e.currentTarget.getAttribute('data-index'));
        updateQty(index, -1);
      });
    });
    listEl.querySelectorAll('.qty-plus').forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        const index = Number(e.currentTarget.getAttribute('data-index'));
        updateQty(index, 1);
      });
    });

    // bind remove
    listEl.querySelectorAll('.remove').forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        const index = Number(e.currentTarget.getAttribute('data-index'));
        removeItem(index);
      });
    });
  }

  function bindActions(){
    const clearBtn = document.getElementById('clearCart');
    if (clearBtn){
      clearBtn.addEventListener('click', ()=>{
        if (confirm('Deseja esvaziar o carrinho?')){
          setItems([]);
          render();
          if (window.updateCartBadge) window.updateCartBadge();
        }
      });
    }
    const checkoutBtn = document.getElementById('proceedCheckout');
    if (checkoutBtn){
      checkoutBtn.addEventListener('click', ()=>{
        const items = getItems();
        if (!items.length){
          alert('Seu carrinho está vazio.');
          return;
        }
        if (typeof window.startPixCheckout === 'function') {
          window.startPixCheckout();
        } else {
          alert('Checkout PIX indisponível no momento. Tente novamente.');
        }
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function(){
    bindActions();
    render();
  });
})();
