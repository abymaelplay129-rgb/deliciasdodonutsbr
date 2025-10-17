// Cart badge counter - updates dynamically
(function(){
  function updateCartBadge(){
    try {
      const items = JSON.parse(localStorage.getItem('cartItems') || '[]');
      const badge = document.getElementById('cartBadge');
      if (!badge) return;
      
      const totalQty = items.reduce((sum, item) => sum + (Number(item.qty) || 1), 0);
      
      if (totalQty > 0) {
        badge.textContent = totalQty > 99 ? '99+' : totalQty;
        badge.style.display = 'flex';
      } else {
        badge.style.display = 'none';
      }
    } catch(e) {
      console.error('Error updating cart badge:', e);
    }
  }
  
  // Update on page load
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', updateCartBadge);
  } else {
    updateCartBadge();
  }
  
  // Update when storage changes (from other tabs)
  window.addEventListener('storage', function(e){
    if (e.key === 'cartItems') {
      updateCartBadge();
    }
  });
  
  // Poll every 2 seconds for same-tab updates
  setInterval(updateCartBadge, 2000);
  
  // Expose function globally for manual updates
  window.updateCartBadge = updateCartBadge;
})();
