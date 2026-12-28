<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>GuriKiro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background:#f6f8fc; color:#0b1b3f; }
  .nav-link { font-weight:600; color:#0d6efd; }
  .hero { min-height:430px; border-radius:20px; padding:50px 6% 90px; color:#fff;
          background:linear-gradient(90deg,#04153df2 30%,#04153d22 75%), url(images/hero.jpg) center/cover; }
  .hero h1 { font-size:clamp(32px,5vw,54px); font-weight:800; max-width:520px; }
  .search-box { position:relative; margin:-55px 3% 35px; background:#fff; border-radius:16px;
                padding:20px; box-shadow:0 10px 30px #0b1b3f22; }
  .card { border:0; border-radius:16px; overflow:hidden; transition:.25s; }
  .card:hover { transform:translateY(-6px); box-shadow:0 14px 30px #0b1b3f2e !important; }
  .btn { border-radius:8px; }
  @media (max-width: 576px) { .hero { min-height:340px; } }
  @media (max-width: 767.98px) {
    #menu.show { position:fixed; top:0; right:0; width:240px; height:100vh; z-index:2000;
                 background:#fff; padding:20px; box-shadow:-8px 0 30px #0b1b3f40; }
  }
</style>
</head>
<body>
<nav class="navbar navbar-expand-md bg-white shadow-sm sticky-top py-3">
  <div class="container">
    <a class="navbar-brand fs-3 fw-bold text-primary" href="index.php">GuriKiro</a>
    <button class="navbar-toggler" type="button" aria-label="Menu"
            onclick="document.getElementById('menu').classList.toggle('show')">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="menu">
      <div class="navbar-nav gap-md-3">
        <button type="button" class="btn-close d-md-none align-self-end mb-3" aria-label="Close"
                onclick="document.getElementById('menu').classList.remove('show')"></button>
        <a class="nav-link" href="index.php">Home</a>
        <a class="nav-link" href="houses.php">Houses</a>
        <a class="nav-link" href="dashboard.php">Dashboard</a>
        <a class="nav-link" href="cart.php">Cart <span class="badge bg-success" id="cartCount">0</span></a>
        <a class="nav-link" href="contact.php">Contact</a>
        <?php if (!empty($_SESSION["user"])): ?>
          <a class="nav-link text-danger" href="logout.php">Logout (<?= h($_SESSION["user"]) ?>)</a>
        <?php else: ?>
          <a class="nav-link" href="login.php">Login</a>
          <a class="nav-link" href="register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div id="alertBox"></div>