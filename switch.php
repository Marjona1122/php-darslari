<?php
//$day = "Dushanba";

//switch ($day) {
//case "Dushanba":
//echo "Bugun haftaning birinchi kuni";
//break;
//case "Seshanba":
//echo "Bugun ish kuni";
//break;
//case "Chorshanba":
//echo "Bugun mashxulot kuni";
//break;
//case "Payshanba":
//echo "Bugun dam olish kuni";
//break;
//case "Juma":
//echo "Bugun mashq kuni";
//break;
//case "Shanba":
//echo "Bugun dars qilish kuni";
//break;
//case "Yakshanba":
//echo "Bugun haftaning oxirgi kuni";
//break;
//default:
//echo "Bunday hafta kuni mavjud emas";
//}

//switch ($day) {
//case "Dushanba":
//case "Seshanba":
//echo "Ish kuni";
//case "Shanba":
//case "Yakshanba":
//echo "Bugun dam olish kuni";
//break;
//default:
//echo "Bunday hafta kuni mavjud emas";
//}

$ranglar = "Qizil";
switch ($ranglar) {
case "Qizil":
 echo "Stop!";
break;
case "Sariq":
 echo "Diqqat!";
break;
case "Yashil":
 echo "Harakatlanish mumkin!";
break;
default:
 echo "Bunday rang mavjud emas";
}
?>