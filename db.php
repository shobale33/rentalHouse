<?php
$pdo = new PDO("mysql:host=localhost;dbname=gurikiro;charset=utf8mb4", "root", "majid123", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
function h($v) { return htmlspecialchars((string) $v); }
function pic($p, $i = 0) {
    $file = "images/h" . $p["id"] . "_" . ($i + 1) . ".jpg";
    if (file_exists(__DIR__ . "/" . $file)) return $file;
    return "images/p" . (($p["img"] + $i) % 4) . ".jpg";
}
function card($p) { ?>
<div class="col-sm-6 col-lg-3"><div class="card h-100 shadow-sm">
  <img src="<?= pic($p) ?>" class="card-img-top" style="height:180px; object-fit:cover" alt="<?= h($p["name"]) ?>">
  <div class="card-body">
    <span class="badge bg-primary"><?= h($p["category"]) ?></span> <span class="badge bg-secondary"><?= h($p["quality"]) ?></span>
    <h5 class="mt-2"><?= h($p["name"]) ?></h5>
    <p class="text-success fw-bold mb-1">$<?= $p["price"] ?> / month</p>
    <p class="small"><?= h($p["description"]) ?></p>
    <a href="details.php?id=<?= $p["id"] ?>" class="btn btn-outline-primary btn-sm">View Details</a>
    <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $p["id"] ?>)">Add to Cart</button>
  </div>
</div></div>
<?php }