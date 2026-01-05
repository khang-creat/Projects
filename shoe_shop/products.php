<?php
session_start();
include('connect.php'); // File kết nối CSDL

// Hàm xử lý logic tìm kiếm và lọc sản phẩm (Sẽ được viết chi tiết ở bước 2)
function get_products($conn) {
    // Khởi tạo các bộ lọc mặc định
    $sql = "SELECT * FROM SanPham sp 
            LEFT JOIN MauSac ms ON sp.MaMau = ms.MaMau 
            LEFT JOIN MonTheThao mtt ON sp.MaMonTheThao = mtt.MaMonTheThao 
            WHERE 1=1";
    
    $params = [];
    $types = '';

    // Lọc theo THƯƠNG HIỆU (đã có từ index.php)
    if (isset($_GET['brand']) && !empty($_GET['brand'])) {
        $brand = $_GET['brand'];
        // Giả sử TenGiay chứa tên thương hiệu (Adidas, Nike, Vans)
        $sql .= " AND sp.TenGiay LIKE ?";
        $params[] = '%' . $brand . '%';
        $types .= 's';
    }

    // Lọc theo MÀU SẮC
    if (isset($_GET['color']) && !empty($_GET['color'])) {
        $color_id = (int)$_GET['color'];
        $sql .= " AND sp.MaMau = ?";
        $params[] = $color_id;
        $types .= 'i';
    }

    // Lọc theo MÔN THỂ THAO
    if (isset($_GET['sport']) && !empty($_GET['sport'])) {
        $sport_id = (int)$_GET['sport'];
        $sql .= " AND sp.MaMonTheThao = ?";
        $params[] = $sport_id;
        $types .= 'i';
    }
    
    // Thêm ORDER BY (Sắp xếp)
    $sql .= " ORDER BY sp.Gia DESC";

    // Sử dụng Prepared Statement để thực thi truy vấn
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result();
}

$products = get_products($conn);
$colors = $conn->query("SELECT MaMau, TenMau FROM MauSac");
$sports = $conn->query("SELECT MaMonTheThao, TenMonTheThao FROM MonTheThao");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm - Cửa Hàng Giày</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
</head>
<body>
    <header class="header">...</header>

    <main class="main-content container">
        <h1>Tất cả Sản phẩm</h1>

        <div class="product-page-layout">
            
            <aside class="sidebar-filters">
                <h2>Lọc theo Đặc tính</h2>
                
                <form action="products.php" method="GET">
                    <?php if (isset($_GET['brand'])): ?>
                        <input type="hidden" name="brand" value="<?php echo htmlspecialchars($_GET['brand']); ?>">
                    <?php endif; ?>

                    <div class="filter-group">
                        <h4>Màu sắc</h4>
                        <?php while($color = $colors->fetch_assoc()): ?>
                            <label>
                                <input type="radio" name="color" value="<?php echo $color['MaMau']; ?>" 
                                    <?php if (isset($_GET['color']) && $_GET['color'] == $color['MaMau']) echo 'checked'; ?>>
                                <?php echo htmlspecialchars($color['TenMau']); ?>
                            </label><br>
                        <?php endwhile; ?>
                    </div>

                    <div class="filter-group">
                        <h4>Môn thể thao</h4>
                        <?php while($sport = $sports->fetch_assoc()): ?>
                            <label>
                                <input type="radio" name="sport" value="<?php echo $sport['MaMonTheThao']; ?>"
                                    <?php if (isset($_GET['sport']) && $_GET['sport'] == $sport['MaMonTheThao']) echo 'checked'; ?>>
                                <?php echo htmlspecialchars($sport['TenMonTheThao']); ?>
                            </label><br>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="filter-group">
                        <h4>Kích cỡ</h4>
                        <input type="text" name="size" placeholder="Nhập kích cỡ...">
                    </div>
                    
                    <button type="submit" class="btn-filter-apply">Áp dụng Lọc</button>
                    <a href="products.php" class="btn-filter-reset">Xóa Lọc</a>
                </form>
            </aside>

            <section class="products-container">
                <div class="product-grid">
                    <?php if ($products->num_rows > 0): ?>
                        <?php while($product = $products->fetch_assoc()): ?>
                            <div class="product-card">
                                <img src="images/<?php echo $product['HinhAnh'] ?? 'default.jpg'; ?>" alt="<?php echo $product['TenGiay']; ?>">
                                <h3><?php echo htmlspecialchars($product['TenGiay']); ?></h3>
                                <p class="price"><?php echo number_format($product['Gia'], 0, ',', '.'); ?> VNĐ</p>
                                <a href="cart.php?action=add&id=<?php echo $product['MaGiay']; ?>" class="btn-add-cart">
                                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                                </a>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="grid-column: 1 / -1; text-align: center;">Không tìm thấy sản phẩm nào phù hợp với tiêu chí lọc.</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <footer>...</footer>
</body>
</html>