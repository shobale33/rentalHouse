```php
<?php

$host = getenv("MYSQLHOST");
$port = getenv("MYSQLPORT") ?: "3306";
$dbname = getenv("MYSQLDATABASE");
$user = getenv("MYSQLUSER");
$password = getenv("MYSQLPASSWORD");

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Database connection failed.");
}

function h($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function pic($p, $i = 0) {
    $file = "images/h" . $p["id"] . "_" . ($i + 1) . ".jpg";

    if (file_exists(__DIR__ . "/" . $file)) {
        return $file;
    }

    return "images/p" . (($p["img"] + $i) % 4) . ".jpg";
}

function card($p) { ?>
<div class="col-sm-6 col-lg-3">
    <div class="card h-100 shadow-sm">
        <img src="<?= pic($p) ?>"
             class="card-img-top"
             style="height:180px; object-fit:cover"
             alt="<?= h($p["name"]) ?>">

        <div class="card-body">
            <span class="badge bg-primary"><?= h($p["category"]) ?></span>
            <span class="badge bg-secondary"><?= h($p["quality"]) ?></span>

            <h5 class="mt-2"><?= h($p["name"]) ?></h5>

            <p class="text-success fw-bold mb-1">
                $<?= h($p["price"]) ?> / month
            </p>

            <p class="small"><?= h($p["description"]) ?></p>

            <a href="details.php?id=<?= h($p["id"]) ?>"
               class="btn btn-outline-primary btn-sm">
                View Details
            </a>

            <button class="btn btn-primary btn-sm"
                    onclick="addToCart(<?= (int)$p["id"] ?>)">
                Add to Cart
            </button>
        </div>
    </div>
</div>
<?php } ?>
```