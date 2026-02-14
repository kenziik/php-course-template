<?php
$address = "amsterdam";
echo ucfirst($address);

$deliveryTime = 45;
if ($deliveryTime > 60) {
    echo " Доставка долгая ";
}
elseif ($deliveryTime < 60) {
    echo " Доставка быстрая ";
}

$bluda = [2, 1, 3];
$sum = 0;
foreach ($bluda as $value) {
    $sum += $value;
}
echo " Общее кол-во блюд: ", $sum;


$isPaid = true;
if ($isPaid == true) {
    echo " Оплата прошла успешно ";
}
elseif ($isPaid == false) {
    echo " Оплата не прошла ";
}


isFastDelivery(120);
function isFastDelivery(int $minutes) {
if ($minutes < 60) {
    echo " True ";
}
elseif ($minutes > 60) {
    echo " False ";
}
}
?>