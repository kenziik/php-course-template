<?php
$username = "alex_1995";
if (str_contains($username, '_')) {
    echo "Содержит символ _";
}
else  {
    echo "Не содержит символ _";
}
 
$likes = 75;
if ($likes > 100) {
    echo "  Популярный пост";
}
elseif ($likes < 100) {
    echo " Обычный пост";
}


$likes = [10, 20, 30];
$sum = 0;
foreach($likes as $value) {
    $sum += $value;
}
echo " Общее кол-во лайков ", $sum;


$isOnline = false;
if ($isOnline == true) {
    echo " Пользователь онлайн ";
}
elseif ($isOnline == false) {
    echo " Не в сети ";
}


hasManyLikes(90);
function hasManyLikes(int $likes) {
if ($likes > 100) {
    echo "True";
}
elseif ($likes < 100) {
    echo "False";
}
} 

?>