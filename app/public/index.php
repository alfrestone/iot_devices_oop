<?php

// declare(strict_types=1);

// header('Content-Type: text/plain; charset=utf-8');

// echo 'PHP ' . PHP_VERSION . " is running\n";

// try {
//     $dsn = sprintf(
//         'pgsql:host=%s;port=%s;dbname=%s',
//         getenv('DB_HOST'),
//         getenv('DB_PORT'),
//         getenv('DB_NAME')
//     );
//     $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASSWORD'));

//     echo 'Connected to PostgreSQL ' . $pdo->query('SHOW server_version')->fetchColumn() . "\n";
// } catch (PDOException $e) {
//     http_response_code(500);
//     error_log($e->getMessage());
//     echo "Database connection failed, see: docker compose logs php\n";
// }


require __DIR__ . '/../classes/Database.php';
try {
    $database = new Database();

    $connection = $database->get_connection();

    $connection -> query('');
    echo 'Connected to PostgreSQL successfully!';
} catch (Exception $e) {
    echo 'error: ' . $e;
}
