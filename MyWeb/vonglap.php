<?php
//Vòng lặp for, while, do..while
//for
echo "for <br>";
for ($i = 1; $i <= 5; $i++)
{
	echo "i = ".$i."<br>";
}
//while
echo "while <br>";
$i = 1;
while ($i <= 5)
{
	echo "i = ".$i."<br>";
	$i++;
}
//do...while
echo "do...while <br>";
$i = 6;
do
{
	echo "i = ".$i."<br>";
	$i++; 
}
while ($i <= 5);
//do..while thường được dùng để xây dựng thực đơn


//foreach được sử dụng để lặp trong mảng
echo "<hr>";
$cars = array ("Toyota", "Volvo", "Mitsubishi", "Honda");
foreach ($cars as $car)
{
	echo ($car);
	echo ("<br>");
}
echo "<hr>";
for ($i = 0; $i <= 3; $i++)
{
	echo ($cars[$i]);
	echo ("<br>");
}

?>