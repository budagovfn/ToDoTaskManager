<?php
require __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

set_exception_handler(function (Throwable $e) {
	error_log($e->getMessage());
	http_response_code(500);
	die('Something went wrong. Please try again later.');
});

try {
	$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	$conn->set_charset('utf8mb4');
	$conn->query("SET time_zone = '+04:00'");
} catch (mysqli_sql_exception $e) {
	error_log($e->getMessage());
	http_response_code(503);
	die('The database is not available. Please try again later.');
}
