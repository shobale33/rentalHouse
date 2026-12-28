<?php
require_once "db.php";
$sql = "SELECT * FROM houses WHERE name LIKE ?";
$values = ["%" . trim($_GET["search"] ?? "") . "%"];
foreach (["category", "quality"] as $key) {
    if (!empty($_GET[$key])) { $sql .= " AND $key = ?"; $values[] = $_GET[$key]; }
}
if (!empty($_GET["max"])) { $sql .= " AND price <= ?"; $values[] = (int) $_GET["max"]; }
$sort = $_GET["sort"] ?? "";
$sql .= $sort === "low" ? " ORDER BY price" : ($sort === "high" ? " ORDER BY price DESC" : " ORDER BY id");
$stmt = $pdo->prepare($sql);
$stmt->execute($values);
$houses = $stmt->fetchAll();

if (isset($_GET["ajax"])) {
    foreach ($houses as $p) card($p);
    if (!$houses) echo "<p>No houses found.</p>";
    exit;
}
require "header.php";
?>
<h2 class="fw-bold">All Houses</h2>
<form id="filters" class="row g-2 mb-4" onsubmit="return false">
  <div class="col-md-4">
    <input name="search" class="form-control" placeholder="Search by name" value="<?= h($_GET["search"] ?? "") ?>">
  </div>
  <div class="col-md-2">
    <select name="category" class="form-select">
      <option value="">All types</option>
      <option>Apartment</option>
      <option>Villa</option>
      <option>Family House</option>
      <option>Townhouse</option>
      <option>Single Room</option>
    </select>
  </div>
  <div class="col-md-2">
    <select name="quality" class="form-select">
      <option value="">All quality</option>
      <option>Premium</option>
      <option>Standard</option>
      <option>Basic</option>
    </select>
  </div>
  <div class="col-md-2">
    <input type="number" name="max" min="0" class="form-control" placeholder="Max price">
  </div>
  <div class="col-md-2">
    <select name="sort" class="form-select">
      <option value="">Sort by price</option>
      <option value="low">Low to high</option>
      <option value="high">High to low</option>
    </select>
  </div>
</form>
<div class="row g-4" id="houseList">
  <?php foreach ($houses as $p) card($p); ?>
  <?php if (!$houses) echo "<p>No houses found.</p>"; ?>
</div>
<?php require "footer.php"; ?>
<script>
const filters = document.getElementById("filters");
let latest = 0;
filters.addEventListener("input", function () {
  const request = ++latest;
  const params = new URLSearchParams(new FormData(filters));
  params.append("ajax", "1");
  fetch("houses.php?" + params)
    .then(function (r) { if (!r.ok) throw new Error(); return r.text(); })
    .then(function (html) {
      if (request === latest) document.getElementById("houseList").innerHTML = html;
    })
    .catch(function () { document.getElementById("houseList").innerHTML = "Could not load houses."; });
});
</script>