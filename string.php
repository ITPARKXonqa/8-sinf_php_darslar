<?php 
$ism = "Sarvar";
$familiya = "Rajabov";

echo $ism." ".$familiya;
$x = '';
$x .= $ism; 
$x .= " ";
$x .= $familiya;
echo "\n";
echo $x;
echo "\n";
$a = " Hello\nWorld! "; 

echo trim(str_replace("\n","<br>",$a));
$dars = "Dars: PHP asoslari"; // substr();
echo substr($dars,6,3);



?>