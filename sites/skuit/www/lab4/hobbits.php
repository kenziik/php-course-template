<h1>🧙‍♂️ Подготовка хоббитов к путешествию</h1>
<?php
$allHobbits = ["Фродо", "Сэм", "Мери", "Пиппин", "Бильбо", "Тук", "Лобелия", "Рози", "Фатти Болджер", "Одо", "Фредегар"];
$partySize = rand(2, 5);
shuffle($allHobbits);
$party = array_slice($allHobbits, 0, $partySize);
$names = implode(", ", $party);
$countParty = count($party);
$transports = ["Лошадь", "осёл", "повозка", "нет транспорта", "пони"];
$myTransport = rand(0, 4);
$transport = $transports[$myTransport];
$allSupplies = ["Бинты", "Вода", "Яблоки", "Грибы", "Ягоды", "Мясо", "Апельсины"];
$SuppliesSize = rand(2, 5);
shuffle($allSupplies);
$supplyRandom = array_slice($allSupplies, 0, $SuppliesSize);
$partyEvents = [
    "{name} решил испечь пирог перед выходом",
    "{name} не смог найти свой плащ, пришлось искать всем вместе.",
    "{name} потерял карту и пришлось искать ее по всему дому.",
    "{name} помог собрать лишний мешок орехов, и это задержало выход.",
    "{name} наоборот всех поторопил, и сборы пошли быстрее!"
];
$eventsCount = rand(1, 3);
shuffle($party);
$selectedHobbits = array_slice($party, 0, $eventsCount);
shuffle($partyEvents);
$events = array_slice($partyEvents, 0, $eventsCount);
$eventsRandom = [];
foreach ($events as $eventTemplate) {
    $name = $selectedHobbits[array_rand($selectedHobbits)];
    $event = str_replace('{name}', $name, $eventTemplate);
    $eventsRandom[] = $event;
}
$delayDays = count($supplyRandom) + count($eventsRandom);
$nazgulDays = 5;



?>


<div class = 'block'>
    В поход отправятся <?= $countParty?> хоббитов: <?= $names?><br>
</div>

<div class = 'block'>
    <?if ($transport === 'Нет транспорта') {?>
        К сожалению, транспорта нет. Хоббитам придется идти пешком!
    <?} else {?>
        Хоббиты нашли транспорт: <?=$transport?>
    <?}?>
</div>

<div class = 'block'>
    Собрали припасы: <br>
    <?
    foreach ($supplyRandom as $supply) {
        echo("- $supply <br>");
    }
        ?>
</div>

<div class = 'block'>
    Случившиеся события: <br>
    <?foreach ($eventsRandom as $event) {
        echo("- $event <br>");
    }?>
</div>

<div class = 'block'>
    Столько дней собирались хоббиты: <?= $delayDays?><br>
</div>

<div class = 'block'>
<?
if ($delayDays < $nazgulDays) {
    echo "✨ Хоббиты успели выйти в путь раньше назгулов!";
} elseif ($delayDays == $nazgulDays) {
    echo "✨ Хоббиты успели от назгулов в самый последний момент.";
} else {
    $lateness = $delayDays - $nazgulDays;
    echo "⚔️ Назгулы настигли хоббитов! Хоббиты слишком долго собирались и опаздали на $lateness дней.";
    }?>
</div>