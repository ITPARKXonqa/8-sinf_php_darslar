<?php
$sonlar1 = array(1,6,5,9,76,56,4,5,5,3,6,4,56);
$sonlar = [1,6,5,9,76,56,4,5,5,3,6,4,56];
echo $sonlar[0];
echo "\n";
$sonlar[0] = 15;
echo $sonlar[0];
// var_dump($sonlar1);
$cars = array("Volvo", "BMW", "Toyota");
foreach ($cars as $x) {
  echo "$x ";
}
echo "\n";

$car = [0=>1455,"brand" => "Cobalt", "model" => "Chevrolet", "year" => 2025,];
$car["year"] = 2024;
echo $car['year'];
?>