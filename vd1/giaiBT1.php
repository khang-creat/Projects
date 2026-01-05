<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="GiaiBT1.php" method="get">
        A = <input type="number" name="a" id=""><br>
        B = <input type="number" name="b" id=""><br>
        <input type="submit" name="submit" value="Tim Nghiem X">
    </form>

    <?php
    if (isset($_GET['submit'])) { //kiem tra co du lieu 
        $a = $_GET['a'];
        $b = $_GET['b'];
        if ($a != 0) 
            echo "X = " . (-$b / $a);
        elseif ($b == 0)
            echo "Phuong trinh vo so nghiem";
        else
            echo "Phuong trinh vo nghiem";
    }
    ?>

</body>
</html>