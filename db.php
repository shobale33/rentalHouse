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

// Abuur jadwalka houses haddii uusan jirin
$pdo->exec("
CREATE TABLE IF NOT EXISTS houses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quality VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    img INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

$count = (int) $pdo->query("SELECT COUNT(*) FROM houses")->fetchColumn();
if ($count === 0) {
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (1, 'Villa Hodan', 'Villa', 'Luxury', 800.00, 'Guri casri ah oo ku yaalla Hodan, 4 qol iyo jiko.', 0)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (2, 'Apartment Madina', 'Apartment', 'Standard', 350.00, 'Guri nadiif ah oo ku yaalla Wadajir/Madiino.', 1)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (3, 'Darusalam Home', 'Villa', 'Luxury', 1200.00, 'Guri weyn oo barxad iyo baarkin leh.', 2)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (4, 'Banaadir Flat', 'Apartment', 'Economy', 250.00, 'Qiimo jaban oo ku yaalla waddada muhiimka ah.', 3)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (5, 'Wadajir Residence', 'House', 'Standard', 450.00, 'Guri ammaan ah oo leh biyo iyo koronto.', 0)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (6, 'Howlwadaag Suite', 'Apartment', 'Standard', 320.00, '2 qol, fadhiga iyo musqusha oo casri ah.', 1)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (7, 'Yaqshid Villa', 'Villa', 'Standard', 600.00, '3 qol oo waaweyn iyo baarkin gaari.', 2)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (8, 'Shangani Loft', 'Apartment', 'Luxury', 700.00, 'Muuqaal qurux badan oo u dhow xeebta.', 3)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (9, 'Waberi Duplex', 'House', 'Luxury', 900.00, 'Dabaq labaad leh oo ku habboon qoys weyn.', 0)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (10, 'Karaan Apartment', 'Apartment', 'Economy', 200.00, '2 qol oo nadiif ah, kirada ugu macquulsan.', 1)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (11, 'Dayniile Compound', 'House', 'Economy', 280.00, 'Barxad ballaaran oo ku habboon xoolaha/baarkinka.', 2)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (12, 'Bondhere Residence', 'Apartment', 'Standard', 380.00, 'Xarunta magaalada u dhow, gaadiidku sahlan yahay.', 3)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (13, 'Hamarweyne Classic', 'House', 'Standard', 400.00, 'Guri dhaqan iyo casri isku darsaday.', 0)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (14, 'Abdiaziz View', 'Villa', 'Luxury', 950.00, 'Muuqaal badda ah iyo qolal waasac ah.', 1)");
    $pdo->exec("INSERT IGNORE INTO houses (id, name, category, quality, price, description, img) VALUES (15, 'Kaxda Garden House', 'House', 'Standard', 420.00, 'Beerta yar oo nadiif ah iyo jawi deggen.', 2)");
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
