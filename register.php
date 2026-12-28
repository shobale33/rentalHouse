<?php
require_once "db.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($username === "" || strlen($password) < 6) {
        $error = "Enter a username and at least 6 characters password.";
    } else {
        try {
            $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)")
                ->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $error = "That username is already taken.";
        }
    }
}
require "header.php";
?>
<form method="post" class="card card-body shadow-sm mx-auto my-5" style="max-width:360px">
  <h3 class="text-center">Register</h3>
  <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
  <input name="username" class="form-control mb-2" placeholder="Username" maxlength="50" required>
  <input type="password" name="password" class="form-control mb-3" placeholder="Password" minlength="6" required>
  <button class="btn btn-primary">Register</button>
  <a href="login.php" class="text-center mt-2">Login</a>
</form>
<?php require "footer.php"; ?>