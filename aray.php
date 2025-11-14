$i =1;
while ($i <= 5) {
	echo $i.",";
	$i++;
}
echo "\n";
$x = 5;
while ($i < 10) {
 $i++;
 if ($i == 3) continue;
 echo $i.","; 
}

echo "\n"

do {
	echo $i;
	$i++;
} while ($i < 6);


$i =1;
$summa = 0;
while($i <=10) {
	$summa += $i;
	$i++;
}
echo "Yig'indi: $summa";

$son = 12345;
echo "\n";
for ($i = 1; $i <=15; $i++) {
	echo $i.",";
}
for($i =1; $i <= 15; $i+=2) {
	echo $i.",";
}