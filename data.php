<?php
$data = "Bu data.php fayli";
$son = 12;
$son2 = 12.8;
$son1 = '12';
$d = [5,3,5,56,5,6];
$as = ['ism' => "Ali",'yoshi' => 20];
echo 3**3;
var_dump(5 == '5');
var_dump(5 === '5');

$a = 2;
$b = 2;
echo ++$a."\n";
echo $b++;

var_dump($a > 2 and $b > 0);
echo "salom". " Ali";

function salom(int $ism):int {
    return $ism;
}

echo salom(12.5);
echo "\n";
$a = 5;
$z = ($a > 4) ? "Yes" : "No";
$x = ($a > 4) ?? "test";
echo $z."\n"; 
echo $x."\n"; 
// *********************
$a = '2';
$b = &$a;
$b .= '1';
echo $a;

$massiv = ["Ali","Vali",54,85,1,5,45];
$m = [
    ['ism' => "Ali", 'yosh' => 2010],
    ['ism' => "Ali1", 'yosh' => 2011],
    ['ism' => "Ali2", 'yosh' => 2009],
];
$i = 0;
while($i < count($massiv)){
    echo $massiv[$i].", ";
    $i++;
}
echo "\n";
var_dump(5 != 5);
var_dump(5 != 8);
$t = "Test ";
$y = "Salom";
$t .= $y;
echo $t; 





?>