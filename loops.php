<?php

echo "1";
echo "2";
echo "3";
echo "4";
echo "5";
echo "6";
echo "7";
echo "8";
echo "9";
echo "10";
echo "\n";

$i = 1;
while($i <= 10){ 
    echo $i.", ";
    if ($i == 8)
        break;
    $i++;
}
echo "\n";
$x = 1;
while($x <= 10){ 
    $x++;
    if ($x == 7)
        continue;
    echo $x.", ";
    
}
echo "\n";
$son = 91551; // 13
$yigindi = 0;
$temp = $son;

while($temp > 0){
    $yigindi += $temp % 10;
    $temp = (int)($temp / 10);
}

echo "$son ning raqamlari yig'indisi $yigindi ga teng";
echo "\n";
$i = 1;
do{
    echo $i.",";
    if($i % 10 == 0){
        echo "\n";
    }
    $i++;
} while($i <= 100);
echo "\n";

$i = 1;
while($i <= 100){
   echo $i.":";
    if($i % 10 == 0){
        echo "\n";
    }
    $i++; 
}

for ($i = 1; $i <= 10; $i++){
    echo $i. ", ";
}
echo "\n";
for ($i = 10; $i >= 1; $i--){
    echo $i. ", ";
}
echo "\n";
for ($i = 2; $i <= 10; $i += 2){
    echo $i. ", ";
    if($i == 8)
        break;
}
echo "\n";
$sonlar = [2,56,45,87,73,4,6,86];

for ($i = 0; $i < count($sonlar); $i++){
    echo $sonlar[$i]." ";
}
echo "\n";
foreach ($sonlar as $item){
    echo $item." ";
}
echo "\n";
$a = 1;
for($i = 1; $i <= 20; $i++){
    $a+=2;
    if($i % 2 == 0)
        echo $i." ";
}
echo $a;
echo "\n";




echo "\n";
for($i = 1; $i <= 20; $i++){
    if($i % 2 == 0){
        echo $i." ";
    }
}

$n = 5;
$k = 1;
for($i = 1; $i <= $n; $i++){
    $k *= $i;
}
echo "Ko'paytma: $k";
echo "\n";
$massiv = [5,3,45,9,4,32,100,8];

function sum_max($massiv){
    $max = $massiv[0];
    foreach ($massiv as $x){
        if ($x > $max)
            $max = $x;
    }
    return $max;
}
echo sum_max($massiv);




?>