const form = document.querySelector('#productForm');
const message = document.querySelector('#message');
const loadMessage = document.querySelector('#loadMessage');
const mode = document.querySelector('#apiMode');
const loadButton = document.querySelector('#loadButton');
const submitButton = document.querySelector('#submitButton');
const status = document.querySelector('#httpStatus');
const responseBody = document.querySelector('#responseBody');
const endpoints = {
  local: {get: 'api/products.php', post: 'api/products.php'},
  remote: {get: 'https://dummyjson.com/products?limit=3', post: 'https://dummyjson.com/products/add'}
};
function renderProducts(products) {
  const list = document.querySelector('#productList');
  list.replaceChildren();
  for (const p of products) {
    const row = document.createElement('tr');
    for (const value of [p.title, p.price, p.stock]) {
      const cell = document.createElement('td'); cell.textContent = value; row.appendChild(cell);
    }
    list.appendChild(row);
  }
}
// W02: submit event, FormData, raw object
// W04: เรียก validateProduct ก่อนส่ง
// W05-W06: async loadProducts(), fetch GET, response.json(), renderProducts
// W07-W08: สร้าง payload และส่ง POST
// W09: response.ok, try/catch/finally, loading state
// W10: แสดง HTTP Status Code
form.addEventListener('submit', event => event.preventDefault()); // แทนที่เมื่อเริ่ม W02
console.log('JavaScript Ready');
