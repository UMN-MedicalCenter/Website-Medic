<?php
/**
 * MEDIC – Service Ultimate Diagnostic
 * DELETE AFTER USE
 */

echo "<h1>Service Ultimate Diagnostic</h1>";
echo "<hr>";

/* ===============================
|  BASIC CHECK
================================ */
echo "<h2>1. PHP & Laravel Bootstrap</h2>";
try {
    require __DIR__.'/../vendor/autoload.php';
    $app = require __DIR__.'/../bootstrap/app.php';
    echo "✔ Laravel booted<br>";
} catch (Throwable $e) {
    die("❌ Laravel bootstrap failed:<br><pre>{$e}</pre>");
}

/* ===============================
|  CONTROLLER CHECK
================================ */
echo "<h2>2. ServiceController</h2>";
if (class_exists(\App\Http\Controllers\ServiceController::class)) {
    echo "✔ ServiceController exists<br>";
} else {
    echo "❌ ServiceController NOT FOUND<br>";
}

/* ===============================
|  MODEL CHECK
================================ */
echo "<h2>3. Service Model</h2>";
if (class_exists(\App\Models\Service::class)) {
    echo "✔ Service model exists<br>";
} else {
    echo "❌ Service model NOT FOUND<br>";
}

/* ===============================
|  DATABASE CHECK
================================ */
echo "<h2>4. Database & Table</h2>";
try {
    $service = new \App\Models\Service;
    $table = $service->getTable();
    echo "✔ Table name: <b>{$table}</b><br>";

    $count = app('db')->table($table)->count();
    echo "✔ Table accessible, rows: {$count}<br>";
} catch (Throwable $e) {
    echo "❌ Database/Table error:<br><pre>{$e}</pre>";
}

/* ===============================
|  VIEW CHECK
================================ */
echo "<h2>5. View Files</h2>";

$views = [
    'pages.service.index',
    'pages.service.form',
    'pages.service.confirm',
];

foreach ($views as $view) {
    if (view()->exists($view)) {
        echo "✔ View exists: {$view}<br>";
    } else {
        echo "❌ View MISSING: {$view}<br>";
    }
}

/* ===============================
|  ROUTE CHECK
================================ */
echo "<h2>6. Route Resolution</h2>";

$routes = [
    'service.index'   => '/service',
    'service.create'  => '/service/form',
    'service.confirm' => '/service/confirm',
];

foreach ($routes as $name => $uri) {
    try {
        route($name);
        echo "✔ Route OK: {$name} ({$uri})<br>";
    } catch (Throwable $e) {
        echo "❌ Route error: {$name}<br>";
    }
}

/* ===============================
|  METHOD EXECUTION TEST
================================ */
echo "<h2>7. Controller Method Execution</h2>";

try {
    $controller = app(\App\Http\Controllers\ServiceController::class);

    if (method_exists($controller, 'index')) {
        echo "✔ index() exists<br>";
    } else {
        echo "❌ index() missing<br>";
    }

    if (method_exists($controller, 'create')) {
        echo "✔ create() exists<br>";
    } else {
        echo "❌ create() missing<br>";
    }

} catch (Throwable $e) {
    echo "❌ Controller execution error:<br><pre>{$e}</pre>";
}

/* ===============================
|  STORAGE & LOG
================================ */
echo "<h2>8. Storage & Logs</h2>";
echo is_writable(storage_path()) ? "✔ storage writable<br>" : "❌ storage not writable<br>";
echo file_exists(storage_path('logs/laravel.log'))
    ? "✔ laravel.log exists<br>"
    : "⚠ laravel.log not found<br>";

echo "<hr><b>DELETE THIS FILE AFTER DEBUGGING</b>";
