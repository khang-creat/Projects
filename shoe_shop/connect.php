<?php
$serverName = "VINCENT\\SQLEXPRESS"; // Tên SQL Server của bạn
$connectionOptions = array(
    "Database" => "QLBG1",  // Tên database
    "Uid" => "",             // Nếu dùng tài khoản SQL thì nhập tên ở đây (vd: sa)
    "PWD" => "",             // Mật khẩu nếu có
    "TrustServerCertificate" => true
);

// Nếu bạn dùng Windows Authentication:
$connectionOptions["IntegratedSecurity"] = true;

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn) {
    echo "✅ Kết nối SQL Server thành công!";
} else {
    echo "❌ Kết nối thất bại.<br>";
    die(print_r(sqlsrv_errors(), true));
}
?>
