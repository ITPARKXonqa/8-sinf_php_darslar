<?php
// $yosh = 19;
// if ($yosh >= 18) {
//     echo "Siz voyaga yetgansiz!";
// }

// if ($yosh >= 18) {
//     echo "Siz voyaga yetgansiz!";
// } else {
//     echo "Siz voyaga yetmagansiz!";
// }

// $ball = 82;
// if ($ball >= 90){
//     echo "A'lo";
// } elseif($ball >= 70) {
//     echo "Yaxshi";
// } elseif($ball >= 50) {
//     echo "Qoniqarli";
// } else {
//     echo "Imtihondan yiqildingiz";
// }

// $login = "Admin";
// $parol = "123456";

// if($login == "Admin" && $parol == "123456"){
//     echo "Xush kelibsiz!";
// } else {
//     echo "Login yoki parol xato!";
// }
$a = 9;
$b = 3;
echo $a % $b;

$x = 19;
if($x == 0){
    echo "Bu son nol";
} elseif($x % 2 == 0){
    echo "Bu son juft";
} else {
    echo "Bu son toq";
}

$summa = 350000;
$chegirma = 0;

if($summa >=500000){
    $chegirma = 0.20;
} elseif($summa >= 200000){
    $chegirma = 0.10;
} elseif($summa >= 100000){
    $chegirma = 0.05;
}
echo "\n";
$a = 12;
$b = 5;
echo 8 % 2;
echo "\n";
echo $a % $b;
echo "\n";
var_dump($a == $b);

if($a > $b){
   echo "$a katta $b dan"; 
} else {
    echo "$b katta $a dan"; 
}

echo "\n";

$x = 49;
$y = 40;

if ($x == $y) {
    echo "Bu sonlar teng";
} elseif($x > $y){
    echo "$x katta $y dan";
} else {
    echo "$x kichik $y dan";
}
// 5 -> "A'lo";
// 4 -> "Yaxshi";
// 3 -> "Qoniqarli";
// 2 -> "Qoniqarsiz";
// 2 dan farqli bo'lsa -> bunday baxo mavjud emas;

$kun = 4;
echo "\n";

for($i = 1; $i <= 20; $i++){
    if($i % 2 == 0){
        echo $i. " ";
    }
}
$x += $y; // $x = $x + $y
echo "\n";

$summa = 1;
for($i = 1; $i <= 20; $i++){
    echo "$i - aylanish";
    $summa += $i; 
    echo "\n";
    echo "Summani qiymati: $summa";
    echo "\n";
}
echo "Yig'indi: $summa";

