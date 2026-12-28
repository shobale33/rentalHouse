<?php
require_once "db.php";

if (isset($_POST["delete_id"])) {
    $stmt = $pdo->prepare("DELETE FROM houses WHERE id = ?");
    $stmt->execute([(int) $_POST["delete_id"]]);
    header("Content-Type: application/json");
    echo json_encode(["success" => $stmt->rowCount() > 0]);
    exit;
}

if (isset($_POST["id"]) && trim($_POST["name"] ?? "") !== "") {
    $stmt = $pdo->prepare("UPDATE houses SET name = ? WHERE id = ?");
    $stmt->execute([trim($_POST["name"]), (int) $_POST["id"]]);
    header("Location: dashboard.php");
    exit;
}

require "header.php";
$houses = $pdo->query("SELECT * FROM houses ORDER BY id")->fetchAll();
$summary = array_count_values(array_column($houses, "category"));
?>
<h2 class="fw-bold">Dashboard</h2>
<p><?= count($houses) ?> houses in <?= count($summary) ?> categories</p>

<div class="row g-3 mb-3">
  <?php foreach ($summary as $name => $count): ?>
    <div class="col-6 col-md"><div class="card card-body shadow-sm text-center">
      <h3><?= $count ?></h3><?= h($name) ?>
    </div></div>
  <?php endforeach; ?>
</div>

<div class="table-responsive">
<table class="table table-bordered bg-white align-middle">
  <tr><th>ID</th><th>Name</th><th>Category</th><th>Rent</th><th>Action</th></tr>
  <?php foreach ($houses as $p): ?>
  <tr>
    <td><?= $p["id"] ?></td>
    <td>
      <form method="post" class="d-flex gap-2">
        <input type="hidden" name="id" value="<?= $p["id"] ?>">
        <input name="name" class="form-control" maxlength="80" value="<?= h($p["name"]) ?>" required>
        <button class="btn btn-warning btn-sm">Update</button>
      </form>
    </td>
    <td><?= h($p["category"]) ?></td>
    <td>$<?= $p["price"] ?></td>
    <td><button type="button" class="btn btn-danger btn-sm" onclick="deleteHouse(<?= $p["id"] ?>, this)">Remove</button></td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require "footer.php"; ?>
<script>
function deleteHouse(id, button) {
  if (!confirm("Delete this house?")) return;
  const data = new FormData();
  data.append("delete_id", id);
  fetch("dashboard.php", { method: "POST", body: data })
    .then(function (r) { return r.json(); })
    .then(function (result) {
      if (!result.success) throw new Error();
      const cart = getCart();
      delete cart[id];
      saveCart(cart);
      button.closest("tr").remove();
    })
    .catch(function () { alert("Could not delete the house."); });
}
</script>