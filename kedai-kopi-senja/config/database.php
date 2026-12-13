<?php
declare(strict_types=1);
// Buat config/database.local.php dari database.local.php.example untuk kredensial hosting.
$localConfig = __DIR__ . '/database.local.php';
if (is_file($localConfig)) { require $localConfig; }
if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
if (!defined('DB_PORT')) define('DB_PORT', '3306');
if (!defined('DB_NAME')) define('DB_NAME', 'kedai_kopi_senja');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
function db(): PDO { static $pdo=null; if($pdo instanceof PDO)return $pdo;
$host=getenv('DB_HOST')?:DB_HOST; $port=getenv('DB_PORT')?:DB_PORT; $name=getenv('DB_NAME')?:DB_NAME; $user=getenv('DB_USER')?:DB_USER; $pass=getenv('DB_PASS')!==false?(string)getenv('DB_PASS'):DB_PASS;
$pdo=new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); return $pdo; }
