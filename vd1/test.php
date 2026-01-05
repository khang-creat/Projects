
<?php
echo "<h2>test.php</h2>";
echo " <br /> ";


?>

<?php
//bt1 
$a = 8;
$b = 5;
echo "Phan du cua $a chia $b la: " . ($a % $b) . "<br>";
echo "<hr/>";

//bt2 Hoán đổi giá trị của $a và $b
$temp = $a;
$a = $b;
$b = $temp;
echo "Sau khi hoan doi: a = $a, b = $b";
echo "<hr />";

//bt3: Xuất ra giá trị trung bình của $a và $b
$trung_binh = ($a + $b) / 2;
echo "<br>Gia tri trung binh cua a va b la: $trung_binh";
echo "<hr />";

//bt4: Kiểm tra a, b cùng dấu hay trái dấu với $a=10, $b=5
$a = 10;
$b = 5;
if (($a > 0 && $b > 0) || ($a < 0 && $b < 0)) {
	echo "<br>a va b cung dau";
} else {
	echo "<br>a va b trai dau";
}
echo "<hr/>";


//bt5: Xuất ra giá trị lớn nhất của $a=10, $b=50, $c=1
$a = 10;
$b = 50;
$c = 1;
$max = $a;
if ($b > $max) $max = $b;
if ($c > $max) $max = $c;
echo "<br>Gia tri lon nhat trong $a, $b, $c la: $max";
echo "<hr/>";

//bt6 : $dtb = 8.0 . viet chuong trinh xep loai 
$dtb = 8.0;
if ($dtb < 0 || $dtb > 10) {
    echo "<br>Nhap sai diem trung binh";
} elseif ($dtb >= 9) {
    echo "<br>Xep loai: Xuat sac";
} elseif ($dtb >= 8) {
    echo "<br>Xep loai: Gioi";
} elseif ($dtb >= 7) {
    echo "<br>Xep loai: Kha";
} elseif ($dtb >= 5) {
    echo "<br>Xep loai: Trung binh";
} else {
    echo "<br>Xep loai: Yeu";
}
echo "<hr/>";

//bt7 : giai phuong trinh ax + b = 0 voi a=10 , b=5
$a = 10;
$b = 5;
if ($a != 0) {
    echo "<br>Nghiem x = " . (-$b / $a);
} elseif ($b == 0) {
    echo "<br>Phuong trinh vo so nghiem";
} else {
    echo "<br>Phuong trinh vo nghiem";
}
echo "<hr/>";

//bt8 : giai phuong ax^2 + bx + c = 0 voi a=3, b=5, c=4
$a = 3;
$b = 5;
$c = 4;

if ($a == 0) {
    // //giai phuong trinh bac nhat
    // if ($b != 0) {
    //     echo "<br>Nghiem x = " . (-$c / $b);
    // } elseif ($c == 0) {
    //     echo "<br>Phuong trinh vo so nghiem";
    // } else {
    //     echo "<br>Phuong trinh vo nghiem";
    // }
    include 'bt7.php';
} 
else {
    //giai phuong trinh bac 2
    $delta = $b * $b - 4 * $a * $c;
    if ($delta < 0) {
        echo "<br>Phuong trinh vo nghiem";
    } elseif ($delta == 0) {
        echo "<br>Phuong trinh co nghiem kep x1 = x2 = " . (-$b / (2 * $a));
    } else {
        echo "<br>Phuong trinh co 2 nghiem phan biet: <br>";
        echo "x1 = " . ((-$b + sqrt($delta)) / (2 * $a)) . "<br>";
        echo "x2 = " . ((-$b - sqrt($delta)) / (2 * $a)) . "<br>";
    }
}