<?php
$city = " rotterdam ";
echo strtoupper($city);

$temperature = -5;
if ($temperature < 0) {
    echo " Мороз ";
}

$temperatureFor3Days = [5, -2, 3];
$sum = 0;
$count = 0;
foreach($temperatureFor3Days as $value) {
    $sum = $sum + $value;
    $count = $count + 1;
}
echo " Среднее: ", $sum/$count;

$isRaining = true;
if ($isRaining == true) {
    echo " Возьмите зонт ";
}
elseif ($isRaining == false) {
    echo " Зонт не нужен ";
}


isCold(-10);
function isCold(int $temperature) {
    if ($temperature < 0) {
        echo "True";
    }
    elseif ($temperature > 0) {
        echo "False";
    }
}



?>