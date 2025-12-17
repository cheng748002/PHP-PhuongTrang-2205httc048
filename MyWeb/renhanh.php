<?php
//Cấu trúc rẽ nhánh
//if, if..elseif, switch..case
$x = 8;
$y = 3;
if ($x <= $y)
	echo "x lớn hơn y <br>";
else
	echo "x không lớn hơn y <br>";

$x = 4;
if ($x === 1)
	echo "Tháng $x có 31 ngày <br>";
elseif ($x === 2)
	echo "Tháng $x có 28 hoặc 29 ngày <br>";
elseif ($x === 3)
	echo "Tháng $x có 31 ngày <br>";
elseif ($x === 4)
	echo "Tháng $x có 30 ngày <br>";

//Switch..case
$m = 11;
switch ($m)
{
	case 1: case 3: case 5: case 7: case 8: case 10: case 12:
		echo "Tháng $m có 31 ngày <br>";
		break;
	case 2:
		echo "Tháng $m có 28 hoặc 29 ngày <br>";
		break;
	case 4: case 6: case 9: case 11: 
		echo "Tháng $m có 30 ngày <br>";
		break;
	default:
		echo "Tháng $m không hợp lệ <br>";
}

//
$x = 5;
$y = 3;
if ($x >= 5 or $y >= 5)
	echo "abc <br>";
else
	echo "def <br>";


?>