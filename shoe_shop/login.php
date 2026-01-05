<div class="form-container">
    <h2>Đăng nhập Hệ thống</h2>
    <form action="login.php" method="POST">
        <label for="username">Tên đăng nhập:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Mật khẩu:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="submit_login">Đăng nhập</button>
    </form>
    <p>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
</div>
<?php

session_start();
include('db_connect.php'); 

if (isset($_POST['submit_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashed_password = md5($password);
    $admin_sql = "SELECT * FROM QuanTriVien WHERE TenAdmin = '$username' AND MatKhau = '$hashed_password'";
    $admin_result = $conn->query($admin_sql);

    if ($admin_result->num_rows == 1) {
        $admin = $admin_result->fetch_assoc();
        $_SESSION['user_id'] = $admin['MaAdmin'];
        $_SESSION['username'] = $admin['TenAdmin'];
        $_SESSION['role'] = 'admin';
        header("Location: admin/dashboard.php"); 
        exit();
    } 
    $user_sql = "SELECT * FROM NguoiDung WHERE TenNguoiDung = '$username' AND MatKhau = '$hashed_password'";
    $user_result = $conn->query($user_sql);

    if ($user_result->num_rows == 1) {
        $user = $user_result->fetch_assoc();
        $_SESSION['user_id'] = $user['MaNguoiDung'];
        $_SESSION['username'] = $user['TenNguoiDung'];
        $_SESSION['role'] = 'user';
        header("Location: index.php"); 
        exit();
    } else {
        $error = "Tên đăng nhập hoặc mật khẩu không chính xác. Vui lòng thử lại.";
    }
}
?>