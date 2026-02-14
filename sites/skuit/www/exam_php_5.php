<?php
$name = "john";
$length = strlen($name);
echo $length;



$steps = 12000;
if ($steps > 10000) {
    echo " Цель выполнена";
}



$steps3days = [8000, 12000, 9000];
$sum = 0;
foreach ($steps3days as $value) {
    $sum += $value;
}
echo " Всего шагов: ", $sum;



$hasMembership = true;
if ($hasMembership = true) {
    echo " Доступ в зал есть";
}
elseif ($hasMembership = false) {
    echo " Доступ в зал отсутсвует";
}


function isGoalReached(int $steps) {
    if ($steps > 10000) {
    echo "True";
    }
    elseif ($steps < 10000) {
    echo "False";
    }
}

isGoalReached(21323);
?>

