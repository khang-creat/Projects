<?php
session_start();
include('connect.php'); 

// BẢO MẬT: Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$action = $_GET['action'] ?? 'add'; // Mặc định là Thêm mới
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

$page_title = ($action == 'edit') ? 'Cập nhật Sản phẩm' : 'Thêm Sản phẩm Mới';

// --- LOGIC LẤY DỮ LIỆU CŨ KHI CHỈNH SỬA (Cập nhật sản phẩm) ---
if ($action == 'edit' && $product_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM SanPham WHERE MaGiay = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $product = $result->fetch_assoc();
    } else {
        // Nếu không tìm thấy sản phẩm, chuyển về trang quản lý
        header("Location: admin.php");
        exit();
    }
}

// Lấy danh sách Màu sắc và Môn Thể Thao (dùng cho Dropdown)
$colors = $conn->query("SELECT MaMau, TenMau FROM MauSac");
$sports = $conn->query("SELECT MaMonTheThao, TenMonTheThao FROM MonTheThao");

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header class="header">...</header> 
    
    <main class="admin-content container">
        <h1><?php echo $page_title; ?></h1>

        <form action="admin_product_process.php" method="POST" enctype="multipart/form-data" class="product-form">
            
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <?php if ($action == 'edit'): ?>
                <input type="hidden" name="MaGiay" value="<?php echo $product_id; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="TenGiay">Tên Giày:</label>
                <input type="text" id="TenGiay" name="TenGiay" required 
                       value="<?php echo $product['TenGiay'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <label for="Gia">Giá (VNĐ):</label>
                <input type="number" id="Gia" name="Gia" required min="0" step="1000"
                       value="<?php echo $product['Gia'] ?? ''; ?>">
            </div>

            <div class="form-group">
                <label for="KichCo">Kích cỡ:</label>
                <input type="text" id="KichCo" name="KichCo" placeholder="VD: 39, 40, 41" 
                       value="<?php echo $product['KichCo'] ?? ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="GioiTinh">Giới tính:</label>
                <select id="GioiTinh" name="GioiTinh" required>
                    <option value="Unisex" <?php if (($product['GioiTinh'] ?? '') == 'Unisex') echo 'selected'; ?>>Unisex</option>
                    <option value="Nam" <?php if (($product['GioiTinh'] ?? '') == 'Nam') echo 'selected'; ?>>Nam</option>
                    <option value="Nữ" <?php if (($product['GioiTinh'] ?? '') == 'Nữ') echo 'selected'; ?>>Nữ</option>
                </select>
            </div>

            <div class="form-group">
                <label for="MaMonTheThao">Môn Thể Thao:</label>
                <select id="MaMonTheThao" name="MaMonTheThao" required>
                    <?php while($sport = $sports->fetch_assoc()): ?>
                        <option value="<?php echo $sport['MaMonTheThao']; ?>"
                            <?php if (($product['MaMonTheThao'] ?? 0) == $sport['MaMonTheThao']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($sport['TenMonTheThao']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="MaMau">Màu Sắc:</label>
                <select id="MaMau" name="MaMau" required>
                    <?php while($color = $colors->fetch_assoc()): ?>
                        <option value="<?php echo $color['MaMau']; ?>"
                            <?php if (($product['MaMau'] ?? 0) == $color['MaMau']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($color['TenMau']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="HinhAnh">Hình ảnh (Nếu có):</label>
                <input type="file" id="HinhAnh" name="HinhAnh" <?php if ($action == 'add') echo 'required'; ?>>
                <?php if ($action == 'edit' && $product['HinhAnh']): ?>
                    <p class="current-image">Ảnh hiện tại: <?php echo $product['HinhAnh']; ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit-form">
                <?php echo ($action == 'edit') ? 'Cập nhật Sản phẩm' : 'Thêm Sản phẩm'; ?>
            </button>
            <a href="admin.php" class="btn-cancel">Hủy</a>
        </form>
    </main>
</body>
</html>