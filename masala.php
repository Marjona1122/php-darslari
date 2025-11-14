<?php

$x = " Hello\nworld! "; 
$x =trim (string: $x) ;
$x = str_reaplace(search: "\n",replaqe: "<br>", subject:$x);
echo $x;
echo "\n";

echo "\n";
$ism ="Mushtariy";
$familya = "Ikromova";
echo $ism." ".$familya;
echo "\n";
$ism .= $familya;
echo $ism;
echo"\n";
echo $familya[0];
echo "\n";
echo substr(string:$familya,offset: 2,length:3);
echo "\n";
echo substr(string:$familya,offset:2);
$dars = "Dars: PHP asoslari";
?>