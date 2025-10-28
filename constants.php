<?php
$ism = "Ali";
$ism = "Bobur";


define("ISM","Akbar");
echo ISM;
define("ISM","Ali");



// PHP Operators
//PHP Arithmetic Operators
$a = 10;
$b = 7;
$c = $a + $b;
echo $c; echo "\n";
$c = $a - $b;
echo $c; echo "\n";
$c = $a * $b;
echo $c; echo "\n";
$c = $a / $b;
echo $c; echo "\n";
$c = $a % $b;
echo "Qoldiqni olish: ",$c; echo "\n";
$c = $a ** $b;
echo $c; echo "\n";

// PHP Assignment Operators

$y = 8;
$x = 6;
// $x = $x + $y;
$x += $y; // x = x + y x = 1 + 8 = 9
echo $x;    
echo "\n";

$z = 8;
$h = 1;
// $z = $z * $h;
$z *= $h; // x = x * y
echo $z;
echo "\n";

// var_dump($a == $b);
// var_dump($a === $b);
// var_dump($a != $b);
// var_dump($a !== $b);
// var_dump($a <> $b);
$a = 10;
$b = 8;
echo $a * $b;



?>