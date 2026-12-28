<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([trim($_POST["username"] ?? "")]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST["password"] ?? "", $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = $user["username"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["admin"] = $user["role"] === "admin";
        header("Location: " . ($_SESSION["admin"] ? "dashboard.php" : "index.php"));
        exit;
    }
    $error = "Wrong username or password.";
}
require "header.php";
?>
<form method="post" class="card card-body shadow-sm mx-auto my-5" style="max-width:360px">
  <h3 class="text-center">Login</h3>
  <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
  <input name="username" class="form-control mb-2" placeholder="Username" required>
  <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
  <button class="btn btn-primary">Login</button>
  <a href="register.php" class="text-center mt-2">Register</a>
</form>
<?php require "footer.php"; ?>