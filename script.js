const button = document.getElementById('loadProductsBtn');
const productsList = document.getElementById('productsList');

button.addEventListener('click', async () => {
  try {
    const response = await fetch('http://localhost:8080/json');

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const products = await response.json();

    productsList.innerHTML = '';

    products.forEach(product => {
      const li = document.createElement('li');
      li.textContent = `${product.name} - R$ ${product.price}`;
      productsList.appendChild(li);
    });

  } catch (error) {
    console.error('Erro ao buscar produtos:', error);
  }
});