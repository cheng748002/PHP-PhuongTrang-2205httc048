
<?php
// Lập trình hướng đối tượng
class Car
{
	//Biến cục bộ
	private $name;
	private $price;
	public $brand;
	
	//Phương thức
	public function getName()
	{
		return $this->name;
	}
	public function setName($name)
	{
		$this->name = $name;
	}
	public function getPrice()
	{
		return $this->price;
	}
	public function setPrice($price)
	{
		$this->price = $price;
	}
	public function displayCar()
	{
		echo "<h2>";
		echo "Car name: ".$this->name."<br>";
		echo "Price: ".$this->price."$.<br>";
		echo "</h2>";
	}
	public function drawTable()
	{
		echo "<table>";
		echo "<tr>";
		echo "<th> Name </th>";
		echo "<th> Price </th>";
		echo "</tr>";
		
		echo "<tr>";
		echo "<td>".$this->name."</td>";
		echo "<td>".$this->price."</td>";
		echo "</tr>";
		echo "</table>";
	}
} //End class definition

$car = new Car();
//$car->name = "Honda City";:Lỗi
$car->setName("Honda City");

//$car->price = 15000;:Lỗi
$car->setPrice(15000);
$car->brand = "Honda";

//Lỗi ở đâu
echo $car->name."<br>";
echo $car->price."<br>";
echo $car->brand."<br>";


$car = new Car();
$car->setName("Toyota");
$car->setPrice(20000);
$car->displayCar();
echo "<p> Display car in a table <br></p>";
$car->drawTable();	
?>