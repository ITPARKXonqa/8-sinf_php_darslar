<?php
// birinchi usul
// $sonlar = array(5,12,35,65,42,1,"test");
// // ikkinchi usul
// $sonlar1 = [8,45,46,8,65,62,5,6,8,2,"test"];
// $cars = array("Volvo", "BMW", "Toyota");
// // var_dump($cars);
// print_r($cars);
// print_r($sonlar);
// echo $sonlar[2];
// echo "\n";
// echo $sonlar[4];
// $sonlar[4] = 45;
// echo "\n";
// echo $sonlar[4];
// echo "\n";
// foreach($sonlar as $item) {
//     echo $item." ";
// }
// // massivga yangi qiymat qo'shish;
// $cars = array("Volvo", "BMW", "Toyota");
// array_push($cars, "Chevrollet");
// echo "\n";
// print_r($cars);
// $cars[] = "BYD";
// print_r($cars);
// // Associative Arrays
// $son = [4,8,"test"];
// echo $son[2];
// echo "\n";
// $user = ["ism" => "Ali", "familiya" => "Masharipov", "t_yili" => 1995];
// echo $user['ism'];
// echo "\n";

// index
$cars = [
    0 => "Cobalt",
    1 => "Test",
];
// bo'sh massiv
$massiv = [];
$massiv[0] = "Ali";
$massiv[1] = "Sarvar";
print_r($massiv);
$massiv1 = [];
$massiv1["ism"] = "Kamol";
$massiv1["familiya"] = "Rustamov";
$massiv1[0] = "Test";
print_r($massiv1);
$sonlar = [5,4,5,82,11,5,41,2,15,41,2,21,7];
print_r($sonlar);
$juft = [];
// foreach
$users = ["ism" => "Ali", "familiya" => "Ozodov","t_yili" => 1986];
foreach ($users as $key => $value) {
    echo $key. ": ". $value.", ";
}
foreach ($users as  $value) {
    echo  $value.", ";
}
$users += ["manzil" => "Xonqa", "yosh" => 24];
print_r($users);

// array_splice($sonlar,9,2);
// unset($sonlar[2]);
print_r($sonlar);

print_r(array_diff($users, ["Ozodov"]));
// Sorting
$sonlar = [5,4,5,82,11,5,41,2,15,41,2,21,7];
sort($sonlar);
print_r($sonlar);

rsort($sonlar);
print_r($sonlar);
// 05.11
$users = [
    "ism" => "Ali", 
    "familiya" => "Ozodov",
    "t_yili" => 1986
];
print_r($users);
$users['familiya'] = "Komilov";
echo $users['familiya'];
echo "\n";
foreach($users as $key => $item){
    echo $key." ".$item.", ";
}
$son = [];
$son['ism1'] = "test1";
$son[0] = 12;
$son[1] = 19;
$son['ism'] = "test";
print_r($son);
echo "<br>";
$sonlar = [5,4,5,82,11,5,41,2,15,41,2,21,7];
array_splice($sonlar,2,2);
print_r($sonlar);

// Multidimensional Arrays
$users = [
    ["ism" => "Ali", "familiya" => "Ozodov","t_yili" => 1986],
    ["ism" => "Odilbek", "familiya" => "Karimov","t_yili" => 1996],
    ["ism" => "Bekzod", "familiya" => "Masharipov","t_yili" => 1998],
];
$son = [[3,6,5,[2,8,56]],6,4,8];
print_r($users);
echo $users[1]['ism']; 
echo "\n";
foreach ($users as $item){
    echo $item['ism'].", ";
}

?>