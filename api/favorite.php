<?php
// favorite.php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "msg" => "請先登入"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$museum_id = $_POST['museum_id'] ?? '';

if (!$museum_id) {
    echo json_encode(["status" => "error", "msg" => "缺少 museum_id"]);
    exit;
}

// 避免重複收藏
$stmt = $pdo->prepare("SELECT * FROM UserFavorite WHERE user_id = ? AND museum_id = ?");
$stmt->execute([$user_id, $museum_id]);
if ($stmt->fetch()) {
    echo json_encode(["status" => "error", "msg" => "已經收藏過了"]);
    exit;
}

// 新增收藏
$stmt = $pdo->prepare("INSERT INTO UserFavorite (user_id, museum_id) VALUES (?, ?)");
$stmt->execute([$user_id, $museum_id]);

echo json_encode(["status" => "success", "msg" => "收藏成功"]);
?>
