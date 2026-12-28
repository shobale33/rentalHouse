<?php
require "header.php";
$stmt = $pdo->prepare("SELECT * FROM houses WHERE id = ?");
$stmt->execute([(int) ($_GET["id"] ?? 0)]);
$p = $stmt->fetch();
if ($p): ?>
  <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Back</a>
  <h2 class="fw-bold"><?= h($p["name"]) ?></h2>
  <span class="badge bg-primary"><?= h($p["category"]) ?></span>
  <span class="badge bg-secondary"><?= h($p["quality"]) ?></span>

  <div class="row g-3 mt-1">
    <?php for ($i = 0; $i < 3; $i++): ?>
      <div class="col-md-4">
        <img src="<?= h(pic($p, $i)) ?>" class="w-100 rounded-4 shadow-sm"
             style="height:260px; object-fit:cover" alt="<?= h($p["name"]) ?>">
      </div>
    <?php endfor; ?>
  </div>

  <h3 class="text-success fw-bold mt-3">$<?= h($p["price"]) ?> / month</h3>
  <p><?= h($p["location"] ?? "Mogadishu") ?> | <?= h($p["rooms"] ?? 3) ?> rooms |
     <?= h($p["baths"] ?? 2) ?> baths | <?= h($p["area"] ?? 120) ?> m²</p>
  <p><?= h($p["description"]) ?></p>
  <button type="button" class="btn btn-primary" onclick="addToCart(<?= (int) $p["id"] ?>)">Add to Cart</button>
<?php else: ?>
  <div class="alert alert-danger">House not found.</div>
<?php endif;
require "footer.php";