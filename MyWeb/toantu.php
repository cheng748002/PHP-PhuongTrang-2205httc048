<?php
//Toán tử số học
echo "Toán tử số học <br>";
$x = 10;
$y = 4;
echo $x + $y. "<br>";
echo $x - $y. "<br>";
echo $x * $y. "<br>";
echo $x / $y. "<br>";
echo $x % $y. "<br>"; //Chia lấy dư
echo $x ** $y. "<br>"; //Lũy thừa

//Phép gán
echo "Phép gán <br>";
$x = 8;
$y = 3;
echo ($x += $y). "<br>"; //$x = $x + $y
echo ($x -= $y). "<br>"; //$x = $x - $y
echo ($x *= $y). "<br>"; //$x = $x * $y
echo ($x /= $y). "<br>"; //$x = $x / $y
echo ($x %= $y). "<br>"; //$x = $x % $y

//Toán tử 1 ngôi: ++,--
$x = 7;
echo $x++ ."<br>";
echo $x-- ."<br>";

$x = 10;
var_dump($x);
echo "<br>";
$y = "8";
var_dump($y);
echo "<br>";
$c = ($x !== $y);
echo $c;
echo "<br>";
var_dump($c);
echo "<br>";

?>