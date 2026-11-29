<?php

mysqli_report(
    MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT
);

try {

    $db = mysqli_connect(
        'localhost',
        'root',
        '',
        'edusource'
    );

    mysqli_set_charset($db, 'utf8mb4');

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    http_response_code(500);

    exit('Database connection failed.
    Import database/edusource.sql first.');

}
