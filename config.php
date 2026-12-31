<?php
if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1;port=3307';
} else {
    $host = 'localhost';             
}
$user = 'np03cs4a250220';
$pass = 'F7MAaWCELqr4ZFc';
$dsn  = "mysql:host=$host;dbname=np03cs4a250236;charset=utf8mb4";