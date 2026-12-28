<?php require "header.php";
$featured = $pdo->query("SELECT * FROM houses WHERE id IN (1,4,7,10,2,3,13,5,14) ORDER BY FIELD(id,1,4,7,10,2,3,13,5,14)")->fetchAll(); ?>
<div class="hero d-flex flex-column justify-content-center">
  <h1>Find your next <span class="text-success">perfect</span> home</h1>
  <p class="fs-5">Welcome to GuriKiro. Houses for rent in Mogadishu.</p>
</div>
<form action="houses.php" class="search-box d-flex gap-2">
  <input name="search" class="form-control" placeholder="Search by name">
  <button class="btn btn-primary">Search</button>
</form>
<h3 class="fw-bold mb-3">Featured Houses</h3>
<div class="row g-4"><?php foreach ($featured as $p) card($p); ?></div>
<?php require "footer.php"; ?>