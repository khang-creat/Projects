

<?php
$a = 5;
$b = 5;
$c = 10;

echo "$a + $b = $c <br>";
echo '$a + $b = $c <br>';
?>

<?php
$a = 5;
$b = 7;
$s = $a + $b;

echo "$a + $b = $s <br>";

$s = << CNTT
day la 
chuoi "heredoc"
$a + $b = $s
CNTT;
echo $s."<br>" ;

$s = <<<'STU'
day la
chuoi 'nowdoc'
$a + $b = $s
STU;
echo $s;
?>

