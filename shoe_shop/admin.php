<?php
session_start();
include('connect.php'); 

// 1. KIỂM TRA QUYỀN TRUY CẬP (Bước đầu tiên trong Sơ đồ Active của Admin)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Nếu chưa đăng nhập hoặc không phải admin, chuyển hướng về trang đăng nhập
    header("Location: login.php");
    exit();
}

// 2. LOGIC LẤY DANH SÁCH SẢN PHẨM
$sql = "SELECT sp.*, ms.TenMau, mtt.TenMonTheThao 
        FROM SanPham sp
        LEFT JOIN MauSac ms ON sp.MaMau = ms.MaMau
        LEFT JOIN MonTheThao mtt ON sp.MaMonTheThao = mtt.MaMonTheThao
        ORDER BY sp.MaGiay DESC";
$products = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    </head>
<body>
    
    <header class="header">
        <h1>ADMIN DASHBOARD</h1>
        <div class="user-info">
            <span>Chào, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn-logout">Đăng xuất</a>
        </div>
    </header>

    <main class="admin-content container">
        <h1>👟 Quản lý Danh mục Sản phẩm</h1>

        <a href="admin_product_form.php?action=add" class="btn-add-new-product">
            <i class="fas fa-plus"></i> Thêm Sản phẩm Mới
        </a>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Tên Giày</th>
                    <th>Giá</th>
                    <th>Kích cỡ</th>
                    <th>Màu sắc</th>
                    <th>Môn thể thao</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($products->num_rows > 0): ?>
                    <?php while($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['MaGiay']; ?></td>
                        <td><?php echo htmlspecialchars($row['TenGiay']); ?></td>
                        <td><?php echo number_format($row['Gia'], 0, ',', '.'); ?> VNĐ</td>
                        <td><?php echo $row['KichCo']; ?></td>
                        <td><?php echo $row['TenMau']; ?></td>
                        <td><?php echo $row['TenMonTheThao']; ?></td>
                        <td>
                            <a href="admin_product_form.php?action=edit&id=<?php echo $row['MaGiay']; ?>" class="btn-action edit">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <a href="admin_product_process.php?action=delete&id=<?php echo $row['MaGiay']; ?>" class="btn-action delete" 
                                onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">
                                <i class="fas fa-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Chưa có sản phẩm nào trong hệ thống.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
    
    <footer>...</footer>
</body>
</html>