<?php
$a = 15;
$b = 43;
echo $a + $b; echo "\n";
$x = 47;
$y = 28;
echo $x + $y; echo "\n";
$i = 14;
$h = 12;
echo $i + $h; echo "\n";
function yigindi($x, $y){
    echo "Yig'indi:" . $x + $y;
}
yigindi(15,43); echo "\n";
yigindi(47,28); echo "\n";
yigindi(14,12); echo "\n";

// echo "Assalomu alaykum! \n";
// echo "Assalomu alaykum! \n";
// echo "Assalomu alaykum! \n";
// echo "Assalomu alaykum! \n";
function salom(){
    echo "Assalomu alaykum! \n";
}

salom();
$i = 14;
$h = 12;
function yosh($t_yil,$x_yil = 2024){
    echo "Sizning yoshingiz: ".$x_yil - $t_yil." da \n";
}

yosh(2011);
yosh(2011,2025);

function sum($x, $y) {
    return $x + $y;
}
$summa = sum(45,14);
if($summa > 30) {
    echo "Summa 80 dan katta";
}

?>