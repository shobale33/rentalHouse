</div>
<footer class="bg-dark text-white text-center py-4">
  <h5>GuriKiro</h5>
  <p><a class="link-light" href="houses.php">Houses</a> | <a class="link-light" href="contact.php">Contact</a></p>
  <p>Mogadishu, Somalia | +252 686011005</p>
  <small>&copy; 2026 GuriKiro. All rights reserved.</small>
</footer>
<a href="https://wa.me/252686011005" class="btn btn-success position-fixed bottom-0 end-0 m-3"><i class="bi bi-whatsapp"></i> Chat</a>
<script>
function getCart() {
  try { return JSON.parse(localStorage.getItem("cart")) || {}; } catch (e) { return {}; }
}
function saveCart(cart) {
  localStorage.setItem("cart", JSON.stringify(cart));
  document.getElementById("cartCount").textContent = Object.keys(cart).length;
}
function addToCart(id) {
  const cart = getCart();
  cart[id] = cart[id] || 1;
  saveCart(cart);
  const box = document.getElementById("alertBox");
  box.innerHTML = '<div class="alert alert-success">Added to cart.</div>';
  setTimeout(function () { box.innerHTML = ""; }, 3000);
}
saveCart(getCart());
</script>
</body>
</html>