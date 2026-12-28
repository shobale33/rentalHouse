<?php
$env = static function (string $key): string {
    $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    return is_string($val) ? trim($val) : "";
};

$host     = $env("MYSQLHOST")     ?: $env("MYSQL_HOST");
$port     = $env("MYSQLPORT")     ?: ($env("MYSQL_PORT")     ?: "3306");
$dbname   = $env("MYSQLDATABASE") ?: ($env("MYSQL_DATABASE") ?: "railway");
$user     = $env("MYSQLUSER")     ?: ($env("MYSQL_USER")     ?: "root");
$password = $env("MYSQLPASSWORD") ?: ($env("MYSQL_PASSWORD") ?: "");

$url = $env("MYSQL_URL") ?: ($env("DATABASE_URL") ?: ($env("MYSQL_PUBLIC_URL") ?: ""));
if ($url !== "") {
    $parts = parse_url($url);
    if (is_array($parts)) {
        $host     = $parts["host"] ?? $host;
        $port     = isset($parts["port"]) ? (string) $parts["port"] : $port;
        $user     = $parts["user"] ?? $user;
        $password = $parts["pass"] ?? $password;
        $pathDb   = ltrim($parts["path"] ?? "", "/");
        if ($pathDb !== "") {
            $dbname = $pathDb;
        }
    }
}

if ($host === "" || $host === "localhost") {
    error_log("DB config error: MYSQLHOST missing or localhost in production");
    if (!headers_sent()) {
        http_response_code(500);
    }
    exit("Database configuration missing (MYSQLHOST).");
}

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 5,
        ]
    );
} catch (PDOException $e) {
    error_log("PDO error: " . $e->getMessage());
    if (!headers_sent()) {
        http_response_code(500);
    }
    exit("Database connection failed.");
}

function h($v): string {
    return htmlspecialchars((string) ($v ?? ""), ENT_QUOTES, "UTF-8");
}

function pic(array $p, int $i = 0): string {
    $id = (int) ($p["id"] ?? 0);
    $file = "images/h" . $id . "_" . ($i + 1) . ".jpg";
    if ($id > 0 && file_exists(__DIR__ . "/" . $file)) {
        return $file;
    }
    $img = (int) ($p["img"] ?? 0);
    $fallbackIndex = (($img + $i) % 4 + 4) % 4;
    return "images/p" . $fallbackIndex . ".jpg";
}

function card(array $p): void {
    $id = (int) ($p["id"] ?? 0);
    ?>
<div class="col-sm-6 col-lg-3">
  <div class="card h-100 shadow-sm">
    <img src="<?= h(pic($p)) ?>" class="card-img-top" style="height:180px; object-fit:cover" alt="<?= h($p["name"] ?? "") ?>">
    <div class="card-body">
      <span class="badge bg-primary"><?= h($p["category"] ?? "") ?></span>
      <span class="badge bg-secondary"><?= h($p["quality"] ?? "") ?></span>
      <h5 class="mt-2"><?= h($p["name"] ?? "") ?></h5>
      <p class="text-success fw-bold mb-1">$<?= h($p["price"] ?? "0") ?> / month</p>
      <p class="small"><?= h($p["description"] ?? "") ?></p>
      <a href="details.php?id=<?= $id ?>" class="btn btn-outline-primary btn-sm">View Details</a>
      <button type="button" class="btn btn-primary btn-sm" onclick="addToCart(<?= $id ?>)">Add to Cart</button>
    </div>
  </div>
</div>
<?php
}
