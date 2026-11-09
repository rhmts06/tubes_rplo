// Form produk: pratinjau keuntungan dan foto secara langsung.
(() => {
  const form = document.getElementById('product-form');
  if (!form) return;

  const rp = (n) => (n < 0 ? '-' : '') + 'Rp ' + Math.abs(Math.round(n)).toLocaleString('id-ID');
  const num = (name) => parseInt(form.elements[name].value, 10) || 0;
  const unit = document.getElementById('pv-unit');
  const total = document.getElementById('pv-total');

  const update = () => {
    const profit = num('sell_price') - num('cost_price');
    unit.textContent = rp(profit);
    total.textContent = rp(profit * num('stock'));
  };
  ['stock', 'cost_price', 'sell_price'].forEach((n) => form.elements[n].addEventListener('input', update));
  update();

  const photo = form.elements['photo'];
  const box = document.getElementById('photo-preview');
  photo.addEventListener('change', () => {
    const file = photo.files && photo.files[0];
    if (!file) return;
    const img = document.createElement('img');
    img.alt = '';
    img.src = URL.createObjectURL(file);
    box.replaceChildren(img);
  });
})();
