<?php
// 允許跨域請求
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=UTF-8');

// 資料庫設定
$serverName = "127.0.0.1,1433";
$connectionOptions = array(
    "Database" => "European_Museum",
    "Uid" => "sa",
    "PWD" => "123",
    "CharacterSet" => "UTF-8"
);

// 嘗試連線
$conn = sqlsrv_connect($serverName, $connectionOptions);
if (!$conn) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// 取得 action
$action = $_GET['action'] ?? '';

if ($action == 'getCountries' && isset($_GET['region'])) {
    $regionName = $_GET['region']; // 例如 "Western Europe"

    $sql = "
        SELECT c.country_id, c.name_en, c.name_zh
        FROM Country c
        JOIN Region r ON c.region_id = r.region_id
        WHERE r.name_en = ?
        ORDER BY c.country_id
    ";
    $stmt = sqlsrv_query($conn, $sql, [$regionName]);

    if ($stmt === false) {
        echo json_encode(['status'=>'error','message'=>'Query failed']);
        exit;
    }

    $countries = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $countries[] = $row;
    }

    echo json_encode(['status'=>'success','data'=>$countries]);
}

// 關閉連線
sqlsrv_close($conn);
?>
