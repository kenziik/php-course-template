<?php
$carModel = "bmw";
echo ucfirst($carModel);

$speed = 130;
if ($speed > 120) {
    echo " Превышение скорости ";
}


$speeds = [60, 80, 100];
$max = 0;
foreach ($speeds as $value) {
    if ($value > $max) {
        $max = $value;
    }
}
echo $max;


$isEngineOn = true;
if ($isEngineOn == true) {
    echo " Двигатель запущен ";
}
elseif ($isEngineOn == false) {
    echo " Двигатель заглушен ";
}


isSpeeding(163);
function isSpeeding(int $speed) {
if ($speed > 120) {
    echo "True";
}
elseif ($speed < 120) {
    echo "False";
}
}


?>