<?php 
$N = rand(10, 100);
$sum = 0;
$i = 1;
while ($i <= $N) {
    $sum = $sum + $i;
    $i = $i + 1;
}
echo " Сумма чисел от 1 до " . $N . " равна: " . $sum;
?>