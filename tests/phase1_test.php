<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;

$failures = 0;

$assert = static function (bool $condition, string $label) use (&$failures): void {
    if ($condition) {
        echo "[PASS] {$label}\n";
    } else {
        $failures++;
        echo "[FAIL] {$label}\n";
    }
};

// 1. Env & Config
$assert(Config::get('database.database') === 'pelayanan', 'Config membaca DB_NAME dari .env');
$assert(Config::get('app.discount.code') === 'WEBPOKE20', 'Config membaca DISCOUNT_CODE dari .env');
$assert(date_default_timezone_get() === 'Asia/Jakarta', 'Timezone diset sesuai APP_TIMEZONE');

// 2. PSR-4 Case-sensitivity check (penting untuk Linux / InfinityFree)
$expectedFiles = [
    'app/Core/Env.php',
    'app/Core/Config.php',
    'app/Core/Database.php',
    'app/Core/Session.php',
    'app/Core/Csrf.php',
    'app/Core/Auth.php',
    'app/Core/Request.php',
    'app/Core/Response.php',
    'app/Core/Router.php',
    'app/Core/View.php',
    'app/Middleware/AuthMiddleware.php',
    'app/Middleware/CsrfMiddleware.php',
    'app/Support/helpers.php',
];
foreach ($expectedFiles as $rel) {
    $full = BASE_PATH . '/' . $rel;
    $real = realpath($full);
    $exactMatch = $real !== false && str_replace('\\', '/', $real) === str_replace('\\', '/', BASE_PATH) . '/' . $rel;
    $assert($exactMatch, "Case-sensitive path cocok untuk Linux: {$rel}");
}

// 3. PDO Singleton & Transaction rollback
$pdo1 = Database::connection();
$pdo2 = Database::connection();
$assert($pdo1 === $pdo2, 'Database::connection() mengembalikan instance PDO Singleton');

$row = $pdo1->query('SELECT COUNT(*) AS total FROM transaksi')->fetch();
$assert(isset($row->total) && (int) $row->total >= 1, 'PDO FETCH_OBJ & query ke tabel transaksi berhasil');

$beforeCount = (int) $pdo1->query('SELECT COUNT(*) AS total FROM daftar')->fetch()->total;
try {
    Database::transaction(static function (PDO $pdo): void {
        $stmt = $pdo->prepare('INSERT INTO daftar (nama, harga) VALUES (:nama, :harga)');
        $stmt->execute(['nama' => '__TEST_ROLLBACK__', 'harga' => 1000]);
        throw new RuntimeException('Simulasi gagal transaksi');
    });
} catch (RuntimeException $e) {
    // Expected
}
$afterCount = (int) $pdo1->query('SELECT COUNT(*) AS total FROM daftar')->fetch()->total;
$assert($beforeCount === $afterCount, 'Database::transaction() melakukan rollback otomatis saat error');

// 4. CSRF & Auth (CLI session simulation)
if (session_status() !== PHP_SESSION_ACTIVE) {
    $_SESSION = [];
}
$token = Csrf::token();
$assert(strlen($token) === 64, 'Csrf::token() menghasilkan 64-char hex token');
$assert(Csrf::verify($token) === true, 'Csrf::verify() valid untuk token yang benar');
$assert(Csrf::verify('invalid-token') === false, 'Csrf::verify() menolak token salah');

// 5. Auth & Middleware + Router dispatch
$_SESSION['admin'] = 9;
$_SESSION['admin_nama'] = 'Tester Admin';
$assert(Auth::check(Auth::ROLE_ADMIN) === true, 'Auth::check(admin) mendeteksi session admin');
$assert(Auth::name(Auth::ROLE_ADMIN) === 'Tester Admin', 'Auth::name(admin) membaca nama admin');

$router = new Router();
$router->get('/cek-admin', static fn(Request $req): string => 'OK_ADMIN', [
    new AuthMiddleware(Auth::ROLE_ADMIN),
]);
$router->post('/cek-csrf', static fn(Request $req): string => 'OK_CSRF', [
    new CsrfMiddleware(),
]);

$getAdmin = $router->dispatch(new Request('GET', '/cek-admin'));
$assert($getAdmin === 'OK_ADMIN', 'Router + AuthMiddleware mengizinkan admin terautentikasi');

$postValidCsrf = $router->dispatch(new Request('POST', '/cek-csrf', [], ['_token' => $token]));
$assert($postValidCsrf === 'OK_CSRF', 'Router + CsrfMiddleware meloloskan POST dengan token valid');

ob_start();
$postBadCsrf = $router->dispatch(new Request('POST', '/cek-csrf', [], ['_token' => 'salah']));
$badCsrfOut = ob_get_clean();
$assert($postBadCsrf === null && str_contains($badCsrfOut, 'CSRF'), 'Router + CsrfMiddleware memblokir POST dengan token salah');

// 6. Helper e() XSS escaping
$assert(e('<script>alert(1)</script>') === '&lt;script&gt;alert(1)&lt;/script&gt;', 'Helper e() melakukan escaping XSS');

echo "\nTotal gagal: {$failures}\n";
exit($failures > 0 ? 1 : 0);
