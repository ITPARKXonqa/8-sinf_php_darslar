<?php
date_default_timezone_set("Asia/Tashkent");
echo "Xozirgi sana:". date("Y-m-d")."<br>";
echo "Xozirgi sana:". date("Y m d")."<br>";
echo "Xozirgi sana:". date("Y.m.d")."<br>";
echo "Xozirgi sana:". date("d.m.Y")."<br>";
echo "Xozirgi sana:". date("d.m.y")."<br>";
echo "Xozirgi sana:". date("D.m.Y")."<br>";
echo "Xozirgi sana:". date("D.M.Y")."<br>";
echo "Xozirgi vaqt:". date("H:i:s")."<br>";
echo "Xozirgi vaqt:". date("H:i:sa")."<br>";
echo "Xozirgi vaqt:". date("h:i:sa")."<br>";
echo "Xozirgi vaqt:". date("l")."<br>";
echo "Xozirgi sana va vaqt: ". date("H:i d.m.Y")."<br>";
echo "Xozirgi sana va vaqt: ". date("d.m.Y H:i")."<br>";
echo "Xozirgi sana: ". date("d F Y")."<br>";
// Unix time
echo "Unix time: ".time()."<br>";
echo "Unix time: ". strtotime("2025-11-14") ."<br>";
// 15.11.2025
echo strtotime("+7 days"). "<br>";
echo date("d.m.Y H:i",strtotime("-7 days")). "<br>";
echo date("Y-m-d",strtotime("last Monday")). "<br>";
echo date("Y-m-d",strtotime("next Year")). "<br>";
echo date("Y-m-d",strtotime("2024-11-14")). "<br>";
$t_yil = "2011-06-15";
$yosh = (time() - strtotime($t_yil)) / (60 * 60 * 24 * 365);
echo (int)$yosh;
?>