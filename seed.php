<?php
declare(strict_types=1);

/**
 * Database seeder for this B2B Portal project.
 *
 * Safe by default:
 * - Run via CLI:   c:\xampp\php\php.exe seed.php
 * - Or via browser ONLY with: /seed.php?run=1&key=seed
 *
 * What it seeds (if tables exist):
 * - users, buyers, suppliers, products, inquiries, orders
 */

require_once __DIR__ . DIRECTORY_SEPARATOR . 'db.php';

function isCli(): bool {
    return PHP_SAPI === 'cli';
}

function mustBeAuthorizedToRun(): void {
    if (isCli()) {
        return;
    }
    $run = $_GET['run'] ?? '';
    $key = $_GET['key'] ?? '';
    if ($run !== '1' || $key !== 'seed') {
        http_response_code(403);
        die('Forbidden. To run: /seed.php?run=1&key=seed');
    }
}

function tableExists(mysqli $conn, string $table): bool {
    $stmt = $conn->prepare("SHOW TABLES LIKE ?");
    if (!$stmt) return false;
    $stmt->bind_param("s", $table);
    $stmt->execute();
    // Avoid relying on mysqlnd (get_result may be unavailable).
    $stmt->store_result();
    $count = $stmt->num_rows;
    $stmt->free_result();
    $stmt->close();
    return $count > 0;
}

function tableColumns(mysqli $conn, string $table): array {
    $cols = [];
    $res = $conn->query("DESCRIBE `" . $conn->real_escape_string($table) . "`");
    if (!$res) return $cols;
    while ($row = $res->fetch_assoc()) {
        if (isset($row['Field'])) $cols[] = $row['Field'];
    }
    return $cols;
}

function hasCol(array $cols, string $col): bool {
    return in_array($col, $cols, true);
}

function randFrom(array $items): string {
    return $items[random_int(0, count($items) - 1)];
}

function randEmail(string $name, int $n): string {
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '.', trim($name))) ?: 'user';
    return $slug . $n . '@example.com';
}

function randPhone(): string {
    // Simple 10-digit style
    return (string)random_int(6000000000, 9999999999);
}

function randAddress(): string {
    $cities = ['Mumbai', 'Delhi', 'Bengaluru', 'Chennai', 'Hyderabad', 'Pune', 'Kolkata', 'Ahmedabad'];
    $streets = ['Industrial Estate', 'Ring Road', 'Tech Park', 'Market Road', 'Warehouse District', 'MG Road'];
    return random_int(10, 999) . ', ' . randFrom($streets) . ', ' . randFrom($cities);
}

function randGst(): string {
    // Not a real GST validator; just a plausible-looking string
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $state = str_pad((string)random_int(1, 35), 2, '0', STR_PAD_LEFT);
    $pan = randFrom(str_split($letters)) . randFrom(str_split($letters)) . randFrom(str_split($letters))
        . random_int(1000, 9999) . randFrom(str_split($letters));
    $suffix = randFrom(str_split($letters)) . 'Z' . random_int(0, 9);
    return $state . $pan . $suffix;
}

function pickImagePath(): ?string {
    // Prefer user-provided product images in uploads/
    $uploads = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
    if (is_dir($uploads)) {
        $files = glob($uploads . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE) ?: [];
        if (!empty($files)) {
            $file = $files[random_int(0, count($files) - 1)];
            return 'uploads/' . basename($file);
        }
    }

    // Fallback to images/
    $dir = __DIR__ . DIRECTORY_SEPARATOR . 'images';
    if (!is_dir($dir)) return null;
    $files = glob($dir . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE) ?: [];
    if (!$files) return null;
    $file = $files[random_int(0, count($files) - 1)];
    return 'images/' . basename($file);
}

function currentDatabase(mysqli $conn): string {
    $res = $conn->query("SELECT DATABASE()");
    if (!$res) return '';
    $row = $res->fetch_row();
    return (string)($row[0] ?? '');
}

function columnExists(mysqli $conn, string $db, string $table, string $column): bool {
    $sql = "SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) return false;
    $stmt->bind_param('sss', $db, $table, $column);
    $stmt->execute();
    $stmt->store_result();
    $ok = $stmt->num_rows > 0;
    $stmt->free_result();
    $stmt->close();
    return $ok;
}

function ensureSchema(mysqli $conn): void {
    $db = currentDatabase($conn);
    if ($db === '') {
        throw new RuntimeException('Unable to detect current database.');
    }

    // Create missing tables required by the app.
    $conn->query("
        CREATE TABLE IF NOT EXISTS users (
            user_id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('buyer','supplier','admin') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS buyers (
            user_id INT PRIMARY KEY,
            contact_details VARCHAR(50) NULL,
            address TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_buyers_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // Your DB already has suppliers/products/inquiries in the screenshot, but ensure required columns exist.
    $conn->query("
        CREATE TABLE IF NOT EXISTS suppliers (
            user_id INT PRIMARY KEY,
            shop_name VARCHAR(255) NOT NULL,
            gst_number VARCHAR(50) NULL,
            address TEXT NULL,
            products TEXT NULL,
            contact_details VARCHAR(50) NULL,
            approved TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_suppliers_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS products (
            product_id INT AUTO_INCREMENT PRIMARY KEY,
            supplier_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            price DECIMAL(10,2) NOT NULL DEFAULT 0,
            stock INT NOT NULL DEFAULT 0,
            image_path VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_products_supplier FOREIGN KEY (supplier_id) REFERENCES users(user_id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS inquiries (
            inquiry_id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            buyer_id INT NOT NULL,
            message TEXT NOT NULL,
            response TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_inquiries_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
            CONSTRAINT fk_inquiries_buyer FOREIGN KEY (buyer_id) REFERENCES users(user_id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS orders (
            order_id INT AUTO_INCREMENT PRIMARY KEY,
            buyer_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            total_price DECIMAL(12,2) NOT NULL DEFAULT 0,
            status VARCHAR(32) NOT NULL DEFAULT 'Pending',
            invoice_path VARCHAR(255) NULL,
            payment_proof VARCHAR(255) NULL,
            payment_status VARCHAR(32) NOT NULL DEFAULT 'Pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_orders_buyer FOREIGN KEY (buyer_id) REFERENCES users(user_id) ON DELETE CASCADE,
            CONSTRAINT fk_orders_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // If existing tables are missing columns, add them (idempotent).
    $alterSpecs = [
        ['suppliers', 'approved', "ALTER TABLE suppliers ADD COLUMN approved TINYINT(1) NOT NULL DEFAULT 0"],
        ['suppliers', 'shop_name', "ALTER TABLE suppliers ADD COLUMN shop_name VARCHAR(255) NOT NULL DEFAULT ''"],
        ['suppliers', 'gst_number', "ALTER TABLE suppliers ADD COLUMN gst_number VARCHAR(50) NULL"],
        ['suppliers', 'address', "ALTER TABLE suppliers ADD COLUMN address TEXT NULL"],
        ['suppliers', 'products', "ALTER TABLE suppliers ADD COLUMN products TEXT NULL"],
        ['suppliers', 'contact_details', "ALTER TABLE suppliers ADD COLUMN contact_details VARCHAR(50) NULL"],

        ['products', 'product_id', "ALTER TABLE products ADD COLUMN product_id INT AUTO_INCREMENT PRIMARY KEY"],
        ['products', 'supplier_id', "ALTER TABLE products ADD COLUMN supplier_id INT NOT NULL"],
        ['products', 'name', "ALTER TABLE products ADD COLUMN name VARCHAR(255) NOT NULL DEFAULT ''"],
        ['products', 'description', "ALTER TABLE products ADD COLUMN description TEXT NULL"],
        ['products', 'price', "ALTER TABLE products ADD COLUMN price DECIMAL(10,2) NOT NULL DEFAULT 0"],
        ['products', 'stock', "ALTER TABLE products ADD COLUMN stock INT NOT NULL DEFAULT 0"],
        ['products', 'image_path', "ALTER TABLE products ADD COLUMN image_path VARCHAR(255) NULL"],

        ['inquiries', 'inquiry_id', "ALTER TABLE inquiries ADD COLUMN inquiry_id INT AUTO_INCREMENT PRIMARY KEY"],
        ['inquiries', 'product_id', "ALTER TABLE inquiries ADD COLUMN product_id INT NOT NULL"],
        ['inquiries', 'buyer_id', "ALTER TABLE inquiries ADD COLUMN buyer_id INT NOT NULL"],
        ['inquiries', 'message', "ALTER TABLE inquiries ADD COLUMN message TEXT NOT NULL"],
        ['inquiries', 'response', "ALTER TABLE inquiries ADD COLUMN response TEXT NULL"],
        ['inquiries', 'created_at', "ALTER TABLE inquiries ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP"],
    ];

    foreach ($alterSpecs as [$table, $col, $sql]) {
        if (tableExists($conn, $table) && !columnExists($conn, $db, $table, $col)) {
            $conn->query($sql);
        }
    }
}

mustBeAuthorizedToRun();

mysqli_report(MYSQLI_REPORT_OFF);
$conn->set_charset('utf8mb4');

// Ensure schema exists (creates missing tables/columns).
ensureSchema($conn);

// Tune counts here
$NUM_SUPPLIERS = 6;
$NUM_BUYERS = 12;
$PRODUCTS_PER_SUPPLIER = 10;
$INQUIRIES_PER_BUYER = 2;
$ORDERS_PER_BUYER = 2;

$tables = ['users', 'buyers', 'suppliers', 'products', 'inquiries', 'orders'];
foreach ($tables as $t) {
    if (!tableExists($conn, $t)) {
        echo "Skipping missing table: {$t}\n";
    }
}

if (!tableExists($conn, 'users')) {
    die("Cannot seed: users table not found.\n");
}

$usersCols = tableColumns($conn, 'users');
$buyersCols = tableExists($conn, 'buyers') ? tableColumns($conn, 'buyers') : [];
$suppliersCols = tableExists($conn, 'suppliers') ? tableColumns($conn, 'suppliers') : [];
$productsCols = tableExists($conn, 'products') ? tableColumns($conn, 'products') : [];
$inquiriesCols = tableExists($conn, 'inquiries') ? tableColumns($conn, 'inquiries') : [];
$ordersCols = tableExists($conn, 'orders') ? tableColumns($conn, 'orders') : [];

// Basic sanity
foreach (['name', 'email', 'password', 'role'] as $col) {
    if (!hasCol($usersCols, $col)) {
        die("Cannot seed: users.{$col} column not found.\n");
    }
}

$companyPrefixes = ['Apex', 'Nova', 'Zenith', 'Prime', 'Vertex', 'BlueStone', 'IronPeak', 'Swift', 'Atlas', 'Orchid'];
$companySuffixes = ['Industries', 'Traders', 'Supplies', 'Components', 'Hardware', 'Manufacturing', 'Enterprises', 'Tools'];

$productFamilies = [
    ['Hydraulic Hose', 'High-pressure braided hose for industrial hydraulics'],
    ['Pneumatic Valve', 'Fast-acting valve for compressed air systems'],
    ['Ball Bearing', 'Low-friction bearing for high-load applications'],
    ['Angle Grinder', 'Heavy-duty grinder for cutting and polishing'],
    ['Steel Pipe', 'ERW steel pipe suitable for industrial use'],
    ['PVC Pipe', 'Chemical-resistant pipe for water/utility'],
    ['Gate Valve', 'Industrial gate valve for flow control'],
    ['Coupling', 'Quick-connect coupling for fluid transfer'],
    ['Fastener Kit', 'Assorted bolts, nuts, and washers kit'],
    ['Filter Cartridge', 'Industrial filter cartridge replacement'],
    ['Sealant', 'High-strength industrial sealant for joints'],
    ['Pipe Fitting', 'Elbow/tee fitting for piping systems'],
];

// Insert users (buyers + suppliers)
$conn->begin_transaction();
try {
    $buyerUserIds = [];
    $supplierUserIds = [];

    // Create suppliers in users (+ suppliers table)
    if (tableExists($conn, 'suppliers')) {
        $uStmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'supplier')");
        if (!$uStmt) throw new RuntimeException("Prepare users insert failed: " . $conn->error);

        $sCols = $suppliersCols;
        $sInsertCols = [];
        $sPlaceholders = [];
        $sTypes = '';

        // Required by app queries
        foreach (['user_id', 'shop_name', 'gst_number', 'address', 'products', 'contact_details'] as $c) {
            if (hasCol($sCols, $c)) {
                $sInsertCols[] = $c;
                $sPlaceholders[] = '?';
                $sTypes .= ($c === 'user_id') ? 'i' : 's';
            }
        }
        if (hasCol($sCols, 'approved')) {
            $sInsertCols[] = 'approved';
            $sPlaceholders[] = '?';
            $sTypes .= 'i';
        }

        $sSql = "INSERT INTO suppliers (" . implode(', ', $sInsertCols) . ") VALUES (" . implode(', ', $sPlaceholders) . ")";
        $sStmt = $conn->prepare($sSql);
        if (!$sStmt) throw new RuntimeException("Prepare suppliers insert failed: " . $conn->error);

        for ($i = 1; $i <= $NUM_SUPPLIERS; $i++) {
            $company = randFrom($companyPrefixes) . ' ' . randFrom($companySuffixes);
            $email = randEmail($company, $i + 100);
            $passHash = password_hash('Password@123', PASSWORD_DEFAULT);

            $uStmt->bind_param('sss', $company, $email, $passHash);
            if (!$uStmt->execute()) throw new RuntimeException("Insert supplier user failed: " . $uStmt->error);
            $uid = (int)$uStmt->insert_id;
            $supplierUserIds[] = $uid;

            // Bind dynamic suppliers insert
            $shop = $company . ' Store';
            $gst = randGst();
            $addr = randAddress();
            $productsLine = 'Industrial Supplies';
            $contact = randPhone();
            $approved = 1;

            $values = [];
            foreach ($sInsertCols as $c) {
                if ($c === 'user_id') $values[] = $uid;
                elseif ($c === 'shop_name') $values[] = $shop;
                elseif ($c === 'gst_number') $values[] = $gst;
                elseif ($c === 'address') $values[] = $addr;
                elseif ($c === 'products') $values[] = $productsLine;
                elseif ($c === 'contact_details') $values[] = $contact;
                elseif ($c === 'approved') $values[] = $approved;
                else $values[] = null;
            }

            // bind_param requires references
            $refs = [];
            foreach ($values as $k => $v) $refs[$k] = &$values[$k];
            array_unshift($refs, $sTypes);
            if (!call_user_func_array([$sStmt, 'bind_param'], $refs)) {
                throw new RuntimeException("Bind suppliers failed: " . $sStmt->error);
            }
            if (!$sStmt->execute()) throw new RuntimeException("Insert supplier failed: " . $sStmt->error);
        }
    }

    // Create buyers in users (+ buyers table)
    if (tableExists($conn, 'buyers')) {
        $uStmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'buyer')");
        if (!$uStmt) throw new RuntimeException("Prepare users insert failed: " . $conn->error);

        $bCols = $buyersCols;
        $bInsertCols = [];
        $bPlaceholders = [];
        $bTypes = '';
        foreach (['user_id', 'contact_details', 'address'] as $c) {
            if (hasCol($bCols, $c)) {
                $bInsertCols[] = $c;
                $bPlaceholders[] = '?';
                $bTypes .= ($c === 'user_id') ? 'i' : 's';
            }
        }
        $bSql = "INSERT INTO buyers (" . implode(', ', $bInsertCols) . ") VALUES (" . implode(', ', $bPlaceholders) . ")";
        $bStmt = $conn->prepare($bSql);
        if (!$bStmt) throw new RuntimeException("Prepare buyers insert failed: " . $conn->error);

        for ($i = 1; $i <= $NUM_BUYERS; $i++) {
            $name = 'Buyer ' . $i;
            $email = randEmail($name, $i + 200);
            $passHash = password_hash('Password@123', PASSWORD_DEFAULT);

            $uStmt->bind_param('sss', $name, $email, $passHash);
            if (!$uStmt->execute()) throw new RuntimeException("Insert buyer user failed: " . $uStmt->error);
            $uid = (int)$uStmt->insert_id;
            $buyerUserIds[] = $uid;

            $contact = randPhone();
            $addr = randAddress();
            $values = [];
            foreach ($bInsertCols as $c) {
                if ($c === 'user_id') $values[] = $uid;
                elseif ($c === 'contact_details') $values[] = $contact;
                elseif ($c === 'address') $values[] = $addr;
                else $values[] = null;
            }
            $refs = [];
            foreach ($values as $k => $v) $refs[$k] = &$values[$k];
            array_unshift($refs, $bTypes);
            if (!call_user_func_array([$bStmt, 'bind_param'], $refs)) {
                throw new RuntimeException("Bind buyers failed: " . $bStmt->error);
            }
            if (!$bStmt->execute()) throw new RuntimeException("Insert buyer failed: " . $bStmt->error);
        }
    }

    // Products
    $productIds = [];
    if (tableExists($conn, 'products') && $supplierUserIds) {
        // Use minimal known columns
        $required = ['supplier_id', 'name', 'description', 'price', 'stock', 'image_path'];
        foreach ($required as $c) {
            if (!hasCol($productsCols, $c)) {
                throw new RuntimeException("Cannot seed products: missing products.{$c}");
            }
        }

        $pStmt = $conn->prepare("INSERT INTO products (supplier_id, name, description, price, stock, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$pStmt) throw new RuntimeException("Prepare products insert failed: " . $conn->error);

        foreach ($supplierUserIds as $sid) {
            for ($j = 1; $j <= $PRODUCTS_PER_SUPPLIER; $j++) {
                [$baseName, $baseDesc] = randFrom($productFamilies);
                $name = $baseName . ' ' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
                $desc = $baseDesc . ' (Batch ' . random_int(1, 50) . ')';
                $price = (float)random_int(250, 25000);
                $stock = (int)random_int(5, 250);
                $img = pickImagePath();
                $pStmt->bind_param('issdis', $sid, $name, $desc, $price, $stock, $img);
                if (!$pStmt->execute()) throw new RuntimeException("Insert product failed: " . $pStmt->error);
                $productIds[] = (int)$pStmt->insert_id;
            }
        }
    }

    // Inquiries
    if (tableExists($conn, 'inquiries') && $buyerUserIds && $productIds) {
        $needed = ['product_id', 'buyer_id', 'message'];
        foreach ($needed as $c) {
            if (!hasCol($inquiriesCols, $c)) {
                throw new RuntimeException("Cannot seed inquiries: missing inquiries.{$c}");
            }
        }
        $iCols = ['product_id', 'buyer_id', 'message'];
        if (hasCol($inquiriesCols, 'response')) $iCols[] = 'response';

        $iSql = "INSERT INTO inquiries (" . implode(', ', $iCols) . ") VALUES (" . rtrim(str_repeat('?,', count($iCols)), ',') . ")";
        $iStmt = $conn->prepare($iSql);
        if (!$iStmt) throw new RuntimeException("Prepare inquiries insert failed: " . $conn->error);

        foreach ($buyerUserIds as $bid) {
            for ($k = 0; $k < $INQUIRIES_PER_BUYER; $k++) {
                $pid = $productIds[random_int(0, count($productIds) - 1)];
                $msg = "Hi, please share MOQ, lead time, and bulk pricing for product #{$pid}.";
                $resp = (random_int(0, 1) === 1) ? "Thanks! MOQ is 10, lead time 5-7 days, bulk discount available." : null;
                if (count($iCols) === 3) {
                    $iStmt->bind_param('iis', $pid, $bid, $msg);
                } else {
                    $iStmt->bind_param('iiss', $pid, $bid, $msg, $resp);
                }
                if (!$iStmt->execute()) throw new RuntimeException("Insert inquiry failed: " . $iStmt->error);
            }
        }
    }

    // Orders
    if (tableExists($conn, 'orders') && $buyerUserIds && $productIds) {
        $needed = ['buyer_id', 'product_id', 'quantity', 'total_price'];
        foreach ($needed as $c) {
            if (!hasCol($ordersCols, $c)) {
                throw new RuntimeException("Cannot seed orders: missing orders.{$c}");
            }
        }

        $oCols = ['buyer_id', 'product_id', 'quantity', 'total_price'];
        if (hasCol($ordersCols, 'payment_status')) $oCols[] = 'payment_status';
        if (hasCol($ordersCols, 'status')) $oCols[] = 'status';

        $oSql = "INSERT INTO orders (" . implode(', ', $oCols) . ") VALUES (" . rtrim(str_repeat('?,', count($oCols)), ',') . ")";
        $oStmt = $conn->prepare($oSql);
        if (!$oStmt) throw new RuntimeException("Prepare orders insert failed: " . $conn->error);

        foreach ($buyerUserIds as $bid) {
            for ($k = 0; $k < $ORDERS_PER_BUYER; $k++) {
                $pid = $productIds[random_int(0, count($productIds) - 1)];
                $qty = (int)random_int(1, 20);
                $unitPrice = (float)random_int(250, 25000);
                $total = $unitPrice * $qty;
                $pay = randFrom(['Pending', 'Processing', 'Paid']);
                $status = randFrom(['Pending', 'Processed', 'Shipped', 'Delivered']);

                // Bind depending on optional cols
                if (count($oCols) === 4) {
                    $oStmt->bind_param('iiid', $bid, $pid, $qty, $total);
                } elseif (count($oCols) === 5 && in_array('payment_status', $oCols, true)) {
                    $oStmt->bind_param('iiids', $bid, $pid, $qty, $total, $pay);
                } elseif (count($oCols) === 5 && in_array('status', $oCols, true)) {
                    $oStmt->bind_param('iiids', $bid, $pid, $qty, $total, $status);
                } else {
                    // both payment_status + status
                    $oStmt->bind_param('iiidss', $bid, $pid, $qty, $total, $pay, $status);
                }

                if (!$oStmt->execute()) throw new RuntimeException("Insert order failed: " . $oStmt->error);
            }
        }
    }

    $conn->commit();
    echo "Seed complete.\n";
    echo "Created suppliers: " . count($supplierUserIds) . "\n";
    echo "Created buyers: " . count($buyerUserIds) . "\n";
    echo "Tip: login with any seeded user email, password: Password@123\n";
} catch (Throwable $e) {
    $conn->rollback();
    http_response_code(500);
    die("Seed failed: " . $e->getMessage() . "\n");
}

