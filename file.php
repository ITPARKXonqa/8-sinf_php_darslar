<?php
//Fayldan ma'lumotlarni o'qish.
$file = fopen("test.txt","r");
$content = fread($file, filesize("test.txt"));
fclose($file);
echo $content."<br>";
// Faylga ma'lumot yozish
$file = fopen("data.txt", "w");
fwrite($file, "Faylga ma'lumot yozish");
fclose($file);
echo "faylga ma'lumot yozildi";
// Faylga ma'lumot qo'shish
$file = fopen("data.txt", "a");
echo "File type: ";
var_dump($file);
fwrite($file, "\nYangi malumot qo'shish");
fclose($file);
echo "Yangi ma'lumot qo'shildi<br>";
// Faylni mavjudligini aniqlash
if (file_exists('test.txt')){
    echo "fayl mavjud";
    unlink("test.txt");
    echo "fayl o'chirildi<br>!";
} else {
    echo "Fayl mavjud emas!";
}

?>