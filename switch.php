<?php 
$day = "kun";     

switch ($day){
    case "Dushanba":
        echo "Bugun haftaning brinchi kuni, Ish kuni";
        break;
    case "Seshanba":
        echo "Ish kuni";  
        break;
    case "Shanba" :
        echo "Bugun dam olish kuni";
        break;
    case "Yakshanba":
        echo "Bugun dam olish kuni";
        break;
    default :
        echo "Bunday  hafta kuni mavjud emas";              
}
switch($day){
    case "Dushanba":
    case "Seshanba":
        echo "Ish kuni";
    case "Shanba" :  
    case "Yakshanba":
        echo "Bugun dam olish kuni";
        break;
    default :
        echo "Bunday hafta kuni mavjud emas";         
}

?>