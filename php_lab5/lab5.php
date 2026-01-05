
<?php
if(isset($_GET['ten'])){
    echo "Tên sản phẩm vừa nhập: " . htmlspecialchars($_GET['ten']);
    echo "<br>";
}
if(isset($_GET['ct'])){
    echo "Cách tìm: " . htmlspecialchars($_GET['ct']);
    echo "<br>";
}
if(isset($_GET['loai'])){
    echo "Loại sản phẩm: ";
    if(is_array($_GET['loai'])){
        echo implode(", ",$_GET['loai']); 
        //implode: Nối các giá trị trong mảng loai[] thành một chuỗi, ngăn cách nhau bằng dấu phẩy.
    }
} else {
    echo "Chưa chọn loại. ";
}
echo "<hr>";
    print_r($_GET);
?>