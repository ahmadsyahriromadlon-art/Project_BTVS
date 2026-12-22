<?php
define('LARAVEL_START', microtime(true));

$isVercel = getenv('VERCEL') === '1' || ($_SERVER['VERCEL'] ?? null) === '1';
$dbConnection = strtolower((string) (
    $_SERVER['DB_CONNECTION']
    ?? $_ENV['DB_CONNECTION']
    ?? getenv('DB_CONNECTION')
    ?: ''
));

if ($isVercel && ($dbConnection === '' || $dbConnection === 'sqlite')) {
    http_response_code(500);
    throw new RuntimeException(
        'Vercel requires a persistent database. Configure DB_CONNECTION=mysql and the DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, and DB_PASSWORD environment variables.'
    );
}

if ($dbConnection === '' || $dbConnection === 'sqlite') {
    $src = __DIR__ . '/../database/database.sqlite';
    $dst = '/tmp/database.sqlite';
    if (!file_exists($dst) && file_exists($src)) {
        copy($src, $dst);
    }
    putenv('DB_CONNECTION=sqlite');
    putenv("DB_DATABASE=$dst");
    $_ENV['DB_CONNECTION'] = $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $dst;
}

foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs'] as $dir) {
    if (!is_dir("/tmp/storage/$dir")) {
        mkdir("/tmp/storage/$dir", 0777, true);
    }
}

$lock = fopen('/tmp/btvs-migrations.lock', 'c');
if ($lock === false) {
    throw new RuntimeException('Unable to create the database migration lock.');
}
$migrationFiles = glob(__DIR__ . '/../database/migrations/*.php') ?: [];
$migrationHashes = array_map(fn (string $file) => hash_file('sha256', $file), $migrationFiles);
$migrationFingerprint = hash('sha256', implode('', $migrationHashes));
$migrationMarker = '/tmp/btvs-migrations-' . $migrationFingerprint . '.done';

try {
    if (!flock($lock, LOCK_EX)) {
        throw new RuntimeException('Unable to lock the database for migrations.');
    }

    if (!is_file($migrationMarker)) {
        require_once __DIR__ . '/../vendor/autoload.php';
        $app = require __DIR__ . '/../bootstrap/app.php';
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $output = new Symfony\Component\Console\Output\BufferedOutput();
        $exitCode = $kernel->call('migrate', ['--force' => true, '--no-interaction' => true], $output);

        if ($exitCode !== 0) {
            throw new RuntimeException('Database migrations failed: ' . $output->fetch());
        }

        file_put_contents($migrationMarker, 'done');
    }
} finally {
    flock($lock, LOCK_UN);
    fclose($lock);
}

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->handleRequest(Illuminate\Http\Request::capture());