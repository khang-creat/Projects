<div class="form-container">
    <h2>Đăng ký Tài khoản Khách hàng</h2>
    <form action="register.php" method="POST">
        <label for="reg_username">Tên đăng nhập:</label>
        <input type="text" id="reg_username" name="reg_username" required>

        <label for="reg_password">Mật khẩu:</label>
        <input type="password" id="reg_password" name="reg_password" required>

        <label for="confirm_password">Xác nhận Mật khẩu:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        
        <button type="submit" name="submit_register">Đăng ký</button>
    </form>
    <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
</div>
<?php
// Bắt đầu session và bao gồm file kết nối CSDL
session_start();
include('db_connect.php'); // Giả định có file này

if (isset($_POST['submit_register'])) {
    $username = $_POST['reg_username'];
    $password = $_POST['reg_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp.";
    } else {
        // 1. Kiểm tra username đã tồn tại chưa
        $check_sql = "SELECT * FROM NguoiDung WHERE TenNguoiDung = '$username'";
        $result = $conn->query($check_sql);

        if ($result->num_rows > 0) {
            $error = "Tên đăng nhập đã tồn tại. Vui lòng chọn tên khác.";
        } else {
            // 2. Mã hóa mật khẩu (Nên dùng password_hash() trong thực tế)
            $hashed_password = md5($password); // Dùng md5() tạm thời theo kiểu cũ
            $maNguoiDung = uniqid(); // Tạo Mã người dùng duy nhất
            $createdAt = date('Y-m-d H:i:s'); // Lấy ngày tạo

            // 3. Chèn dữ liệu vào bảng NguoiDung
            $insert_sql = "INSERT INTO NguoiDung (MaNguoiDung, TenNguoiDung, MatKhau, CreatedAt) 
                           VALUES ('$maNguoiDung', '$username', '$hashed_password', '$createdAt')";

            if ($conn->query($insert_sql) === TRUE) {
                $success = "Đăng ký thành công! Bạn có thể đăng nhập ngay.";
                // Tự động chuyển hướng về trang đăng nhập
                header("Location: login.php?success=register"); 
            } else {
                $error = "Lỗi: " . $conn->error;
            }
        }
    }
}
// Hiển thị form HTML ở phần 1.B
?>