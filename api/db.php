<?php
// db.php (SQL Server)
$host = "localhost";   
$dbname = "European_Museum";
$user = "sa";
$pass = "123";

try {
    
    $pdo = new PDO("sqlsrv:Server=$host;Database=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("資料庫連線失敗: " . $e->getMessage());
}
?>
