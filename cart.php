<?php require "header.php";
$houses = $pdo->query("SELECT id, name, price FROM houses")->fetchAll(); ?>
<h2>Your Cart</h2>
<div class="table-responsive"><table class="table bg-white">
  <thead><tr><th>House</th><th>Rent</th><th>Months</th><th></th></tr></thead>
  <tbody id="items"></tbody>
</table></div>
<h4 id="total"></h4>
<?php require "footer.php"; ?>
<script>
const houses = <?= json_encode($houses) ?>;
function showCart() {
  const cart = getCart();
  let total = 0, rows = "";
  houses.filter(p => cart[p.id]).forEach(p => {
    total += p.price * cart[p.id];
    rows += `<tr><td>${p.name}</td><td>$${p.price}</td>
      <td><input type="number" min="1" value="${cart[p.id]}" class="form-control" onchange="setMonths(${p.id}, this.value)"></td>
      <td><button class="btn btn-danger btn-sm" onclick="removeItem(${p.id})">Remove</button></td></tr>`;
  });
  document.getElementById("items").innerHTML = rows || '<tr><td colspan="4">Your cart is empty.</td></tr>';
  document.getElementById("total").textContent = "Total: $" + total;
}
function setMonths(id, value) {
  const cart = getCart();
  cart[id] = Math.max(1, parseInt(value) || 1);
  saveCart(cart); showCart();
}
function removeItem(id) {
  const cart = getCart();
  delete cart[id];
  saveCart(cart); showCart();
}
showCart();
</script>