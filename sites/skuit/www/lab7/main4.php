<?php
$numbers = [];
for ($i = 0; $i < 10; $i++) {
    $numbers[] = rand(-10, 10);
}
$p = 0;
$m = 0;
foreach ($numbers as $n) {
    if ($n > 0) {
        $p++;
    } elseif ($n < 0) {
        $m++;
    }
}

echo implode(", ", $numbers);
echo "Положительных: $p ";
echo "Отрицательных: $m ";
?>