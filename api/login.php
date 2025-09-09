<?php
ini_set('display_errors', 0); // 不顯示錯誤到前端
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');
session_start();

$serverName = "localhost";  // 或你的 SQL Server 名稱
$connectionOptions = array(
    "Database" => "European_Museum",
    "Uid" => "sa",
    "PWD" => "123",
    "CharacterSet" => "UTF-8"
);

// 建立連線
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    echo json_encode(["status" => "error", "msg" => "資料庫連線失敗"]);
    exit;
}

// 取得 POST 資料
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(["status" => "error", "msg" => "請輸入帳號密碼"]);
    exit;
}


// 查詢使用者
$sql = "SELECT user_id, password_hash FROM UserAccount WHERE username = ?";
$params = array($username);
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    echo json_encode(["status" => "error", "msg" => "SQL 查詢錯誤"]);
    exit;
}

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if ($row && password_verify($password, $row['password_hash'])) {
    $_SESSION['user_id'] = $row['user_id'];
    echo json_encode(["status" => "success", "msg" => "登入成功"]);
} else {
    echo json_encode(["status" => "error", "msg" => "帳號或密碼錯誤"]);
}