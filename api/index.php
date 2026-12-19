<?php
putenv('APP_DEBUG=true');
$_ENV['APP_DEBUG'] = $_SERVER['APP_DEBUG'] = 'true';

$src = __DIR__ . '/../database/database.sqlite';
$dst = '/tmp/database.sqlite';
if (!file_exists($dst) && file_exists($src)) {
    copy($src, $dst);
}
putenv('DB_CONNECTION=sqlite');
putenv("DB_DATABASE=$dst");
$_ENV['DB_CONNECTION'] = $_SERVER['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $dst;

foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs'] as $dir) {
    if (!is_dir("/tmp/storage/$dir")) {
        mkdir("/tmp/storage/$dir", 0777, true);
    }
}

require __DIR__ . '/../public/index.php';