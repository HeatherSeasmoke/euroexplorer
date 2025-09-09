$password_plain = "123";

// 產生雜湊
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

// 輸出雜湊字串
echo $password_hash;