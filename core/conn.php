<?php
require __DIR__ . '/../vendor/autoload.php';
$env = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$env->load();

$host = $_ENV['HOST'];
$db   = $_ENV['DB'];
$user = $_ENV['USER'];
$pass = $_ENV['PASS'];

$conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
// var_dump($conn);

?>
