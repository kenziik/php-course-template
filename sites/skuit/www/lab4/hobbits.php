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
    "array_rand($names) решил испечь пирог перед выходом",
    "array_rand($names) не смог найти свой плащь, пришлось искать всем вместе.",
    "array_rand($names) потерял карту и пришлось искать ее по всему дому.",
    "array_rand($names) помогсобрать лишний мешок орехов, и это задержало выход.",
    "array_rand($names) наоборот всех поторопил, и сборы пошли быстрее!"
];
$events = rand(1,3);
shuffle($partyEvents);
$eventsRandom = array_slice($partyEvents, 0, $events);
$delayDays = count(($supplyRandom)+($eventsRandom));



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
    <?foreach ($supplyRandom as $supply) {
        echo("- $supply <br>");
    }?>
</div>

<div class = 'block'>
    Случившиеся события: <br>
    <?foreach ($eventsRandom as $event) {
        echo("- $event <br>");
    }?>
</div>