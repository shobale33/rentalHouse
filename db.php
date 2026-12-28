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

$url = $env("MYSQL_URL") ?: ($env("DATABASE_URL") ?: $env("MYSQL_PUBLIC_URL"));
if ($url !== "") {
    $parts = parse_url($url);
    if (is_array($parts)) {
        $host     = $parts["host"] ?? $host;
        $port     = isset($parts["port"]) ? (string) $parts["port"] : $port;
        $user     = $parts["user"] ?? $user;
        $password = $parts["pass"] ?? $password;
        $pathDb   = ltrim($parts["path"] ?? "", "/");
        if ($pathDb !== "") $dbname = $pathDb;
    }
}

if ($host === "" || $host === "localhost") {
    http_response_code(500);
    exit("Database configuration missing (MYSQLHOST).");
}

try {
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
} catch (PDOException $e) {
    error_log("PDO error: " . $e->getMessage());
    http_response_code(500);
    exit("Database connection failed.");
}

$pdo->exec("CREATE TABLE IF NOT EXISTS houses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quality VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    img INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$columns = $pdo->query("SHOW COLUMNS FROM houses")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array("rooms", $columns)) {
    $pdo->exec("ALTER TABLE houses ADD rooms INT DEFAULT 3, ADD baths INT DEFAULT 2,
                ADD area INT DEFAULT 120, ADD location VARCHAR(40) DEFAULT 'Mogadishu'");
}

// Run once: empty table, or the old sample houses are still there
$total = (int) $pdo->query("SELECT COUNT(*) FROM houses")->fetchColumn();
$old = (int) $pdo->query("SELECT COUNT(*) FROM houses WHERE name='Villa Hodan'")->fetchColumn();
if ($total === 0 || $old > 0) {
    $pdo->beginTransaction();
    $pdo->exec("DELETE FROM houses");
    $pdo->exec("INSERT INTO houses(id,name,category,price,quality,rooms,baths,area,location,description,img) VALUES
    (1,'Waberi Sea View Apartment','Apartment',420,'Premium',3,2,120,'Waberi','Bright apartment with a sea view.',0),
    (2,'Hodan City Apartment','Apartment',300,'Standard',2,1,90,'Hodan','Close to shops and schools.',0),
    (3,'Howlwadag Apartment','Apartment',220,'Basic',2,1,70,'Howlwadag','Simple and affordable flat.',0),
    (4,'Abdiaziz Villa','Villa',850,'Premium',5,4,250,'Abdiaziz','Large villa with a pool.',1),
    (5,'Hodan Garden Villa','Villa',700,'Premium',4,3,220,'Hodan','Villa with a quiet garden.',1),
    (6,'Karaan Villa','Villa',500,'Standard',4,2,200,'Karaan','Spacious villa near the coast.',1),
    (7,'Dharkenley Family House','Family House',320,'Standard',4,2,180,'Dharkenley','Comfortable home for a family.',2),
    (8,'Wadajir Family House','Family House',280,'Standard',3,2,150,'Wadajir','Family home with a yard.',2),
    (9,'Yaqshid Family House','Family House',230,'Basic',3,1,130,'Yaqshid','Good value family home.',2),
    (10,'Waberi Villa','Villa',550,'Premium',4,3,180,'Waberi','Furnished modern villa.',3),
    (11,'Hodan Villa','Villa',450,'Standard',3,2,150,'Hodan','Compact family villa.',3),
    (12,'Hodan Townhouse','Townhouse',380,'Standard',3,2,140,'Hodan','Modern two-floor townhouse.',2),
    (13,'Student Room Hodan','Single Room',60,'Basic',1,1,16,'Hodan','Room near universities.',3),
    (14,'Waberi Single Room','Single Room',90,'Standard',1,1,20,'Waberi','Clean room in a calm area.',3),
    (15,'Shibis Single Room','Single Room',75,'Basic',1,1,18,'Shibis','Affordable single room.',3)");
    $pdo->commit();
}

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'user'
)");
$pdo->exec("UPDATE users SET role='admin' WHERE username='majid'");

function h($v): string {
    return htmlspecialchars((string) ($v ?? ""), ENT_QUOTES, "UTF-8");
}

function pic(array $p, int $i = 0): string {
    $file = "images/h" . (int) $p["id"] . "_" . ($i + 1) . ".jpg";
    if (file_exists(__DIR__ . "/" . $file)) return $file;
    return "images/p" . (((int) ($p["img"] ?? 0) + $i) % 4) . ".jpg";
}

function card(array $p): void {
    $id = (int) $p["id"];
    ?>
<div class="col-sm-6 col-lg-3">
  <div class="card h-100 shadow-sm">
    <img src="<?= h(pic($p)) ?>" class="card-img-top" style="height:180px; object-fit:cover" alt="<?= h($p["name"]) ?>">
    <div class="card-body">
      <span class="badge bg-primary"><?= h($p["category"]) ?></span>
      <span class="badge bg-secondary"><?= h($p["quality"]) ?></span>
      <h5 class="mt-2"><?= h($p["name"]) ?></h5>
      <p class="text-success fw-bold mb-1">$<?= h($p["price"]) ?> / month</p>
      <p class="small"><?= h($p["description"]) ?></p>
      <a href="details.php?id=<?= $id ?>" class="btn btn-outline-primary btn-sm">View Details</a>
      <button type="button" class="btn btn-primary btn-sm" onclick="addToCart(<?= $id ?>)">Add to Cart</button>
    </div>
  </div>
</div>
<?php
}