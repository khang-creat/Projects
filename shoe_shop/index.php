<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa Hàng Giày</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <div class="logo">
            <img src="images/logo.jpg" alt="Logo Cửa Hàng Giày">
            <h2>Cửa Hàng Giày</h2>
        </div>
        <nav class="navbar">
            <a href="index.php" class="nav-link">Trang chủ</a>
            <div class="dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">SẢN PHẨM</a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="products.php?brand=adidas">ADIDAS</a>
                    <a class="dropdown-item" href="products.php?brand=nike">NIKE</a>
                    <a class="dropdown-item" href="products.php?brand=vans">VANS</a>
                </div>
            </div>

        </nav>
        <div class="user-actions">
            <form class="search-form">
                <input type="text" placeholder="Tìm giày theo tên...">
                <i class="fa-solid fa-magnifying-glass"></i>
            </form>
            <a href="login.php" class="action-link login-btn">
                <i class="fas fa-user"></i> Login
            </a>
        </div>
    </header>
    <main class="main-content">
        </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>