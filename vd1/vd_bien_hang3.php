<?php
$a =5; $b=7; $c="5";
$x1 = $a>$b; $x2= $a==$c; $x3 = $a === $c;

if ($x1==true) echo "x1: true ";
else echo "x1: false ";

if ($x2==true) echo "x2: true ";
else echo "x2: false ";

if ($x3==true) echo "x3: true ";
else echo "x3: false ";
?>

<?php
$a = 0;
$b = 4;
$c = $b / $a;
echo "Gia tri cua c la : $c";
echo "<br>Loi chia cho 0.";
?>

<?php
$a = 0;
$b = 4;
$c = @($b / $a);
echo "Gia tri cua c la : $c";
echo "<br>Loi chia cho 0.";
?>

<?php
$a = 5;
$b = 5;
$c = 10;

echo "$a + $b = $c <br>";
echo '$a + $b = $c <br>';
?>