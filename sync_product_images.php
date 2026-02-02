<?php
declare(strict_types=1);

/**
 * Sync `uploads/` images to `products.image_path`.
 *
 * Run:
 * - Browser: /sync_product_images.php?run=1&key=seed
 *
 * By default it only fills products where image_path is NULL/empty.
 * Use force=1 to overwrite all: /sync_product_images.php?run=1&key=seed&force=1
 */

require_once __DIR__ . DIRECTORY_SEPARATOR . 'db.php';

function mustBeAuthorizedToRun(): void {
    $run = $_GET['run'] ?? '';
    $key = $_GET['key'] ?? '';
    if ($run !== '1' || $key !== 'seed') {
        http_response_code(403);
        die('Forbidden. To run: /sync_product_images.php?run=1&key=seed');
    }
}

function ensureImagePathColumn(mysqli $conn): void {
    $res = $conn->query("DESCRIBE products");
    if (!$res) {
        throw new RuntimeException("DESCRIBE products failed: " . $conn->error);
    }
    $has = false;
    while ($row = $res->fetch_assoc()) {
        if (($row['Field'] ?? '') === 'image_path') {
            $has = true;
            break;
        }
    }
    if ($has) return;

    // Try to add column (ignore duplicate-column errors if race).
    $ok = $conn->query("ALTER TABLE products ADD COLUMN image_path VARCHAR(255) NULL");
    if (!$ok && stripos($conn->error, 'Duplicate column name') === false) {
        throw new RuntimeException("ALTER TABLE products failed: " . $conn->error);
    }
}

function listUploadImages(string $uploadsDir): array {
    if (!is_dir($uploadsDir)) return [];
    $files = glob($uploadsDir . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE) ?: [];
    // exclude directories like uploads/payments (glob doesn't include dirs)
    return array_values(array_filter($files, fn($p) => is_file($p)));
}

mustBeAuthorizedToRun();
$conn->set_charset('utf8mb4');

if (!$conn->query("SELECT 1")) {
    http_response_code(500);
    die("DB connection failed: " . htmlspecialchars($conn->error));
}

ensureImagePathColumn($conn);

$uploadsDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
$images = listUploadImages($uploadsDir);
if (empty($images)) {
    die("No images found in uploads/.\n");
}

$force = ($_GET['force'] ?? '') === '1';

$sql = $force
    ? "SELECT product_id FROM products"
    : "SELECT product_id FROM products WHERE image_path IS NULL OR image_path = ''";

$res = $conn->query($sql);
if (!$res) {
    http_response_code(500);
    die("Query failed: " . $conn->error);
}

$ids = [];
while ($row = $res->fetch_assoc()) {
    $ids[] = (int)$row['product_id'];
}

if (empty($ids)) {
    echo "Nothing to update.\n";
    exit;
}

$stmt = $conn->prepare("UPDATE products SET image_path = ? WHERE product_id = ?");
if (!$stmt) {
    http_response_code(500);
    die("Prepare failed: " . $conn->error);
}

$updated = 0;
foreach ($ids as $pid) {
    $file = $images[random_int(0, count($images) - 1)];
    $path = 'uploads/' . basename($file);
    $stmt->bind_param('si', $path, $pid);
    if ($stmt->execute()) {
        $updated += ($stmt->affected_rows >= 0) ? 1 : 0;
    }
}

echo "Updated products: {$updated}\n";

