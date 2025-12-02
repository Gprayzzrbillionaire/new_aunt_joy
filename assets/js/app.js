// assets/js/app.js
document.addEventListener('input', (e) => {
  if (e.target.matches('.qty-input')) {
    const row = e.target.closest('tr');
    const price = parseFloat(row.dataset.price);
    const qty = parseInt(e.target.value, 10);
    row.querySelector('.line-total').textContent = 'MK ' + (price * qty).toFixed(2);
    updateSubtotal();
  }
});

function updateSubtotal() {
  let sum = 0;
  document.querySelectorAll('.line-total').forEach(td => {
    sum += parseFloat(td.textContent.replace('MK ', ''));
  });
  document.getElementById('subtotal').textContent = 'MK ' + sum.toFixed(2);
}