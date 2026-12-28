<?php

$host     = getenv("MYSQLHOST")     ?: (getenv("MYSQL_HOST")     ?: "");
$port     = getenv("MYSQLPORT")     ?: (getenv("MYSQL_PORT")     ?: "3306");
$dbname   = getenv("MYSQLDATABASE") ?: (getenv("MYSQL_DATABASE") ?: "");
$user     = getenv("MYSQLUSER")     ?: (getenv("MYSQL_USER")     ?: "");
$password = getenv("MYSQLPASSWORD") ?: (getenv("MYSQL_PASSWORD") ?: "");

$url = getenv("MYSQL_URL") ?: (getenv("DATABASE_URL") ?: (getenv("MYSQL_PUBLIC_URL") ?: ""));
if (($host === "" || $dbname === "" || $user === "") && $url !== "") {
    $parts = parse_url($url);
    if (is_array($parts)) {
        $host     = $host     !== "" ? $host     : ($parts["host"] ?? "");
        $port     = $port     !== "" ? $port     : (string) ($parts["port"] ?? "3306");
        $user     = $user     !== "" ? $user     : ($parts["user"] ?? "");
        $password = $password !== "" ? $password : ($parts["pass"] ?? "");
        $pathDb   = ltrim($parts["path"] ?? "", "/");
        $dbname   = $dbname   !== "" ? $dbname   : $pathDb;
    }
}

if ($host === "" || $dbname === "" || $user === "") {
    error_log("Missing MySQL env vars: host={$host}, db={$dbname}, user={$user}");
    if (!headers_sent()) {
        http_response_code(500);
    }
    exit("Database configuration incomplete.");
}

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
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
        <img src="<?= h(pic($p)) ?>"
             class="card-img-top"
             style="height:180px; object-fit:cover"
             alt="<?= h($p["name"] ?? "") ?>">

        <div class="card-body">
            <span class="badge bg-primary"><?= h($p["category"] ?? "") ?></span>
            <span class="badge bg-secondary"><?= h($p["quality"] ?? "") ?></span>

            <h5 class="mt-2"><?= h($p["name"] ?? "") ?></h5>

            <p class="text-success fw-bold mb-1">
                $<?= h($p["price"] ?? "0") ?> / month
            </p>

            <p class="small"><?= h($p["description"] ?? "") ?></p>

            <a href="details.php?id=<?= $id ?>"
               class="btn btn-outline-primary btn-sm">
                View Details
            </a>

            <button type="button"
                    class="btn btn-primary btn-sm"
                    onclick="addToCart(<?= $id ?>)">
                Add to Cart
            </button>
        </div>
    </div>
</div>
<?php
}
