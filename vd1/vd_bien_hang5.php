

<?php
$a = 5;
$b = 7;
$s = $a + $b;

echo "$a + $b = $s <br>";

$s = <<<CNTT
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

