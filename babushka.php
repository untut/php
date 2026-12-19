<?php
echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$bye = 0;

while (true) {
    echo "> ";
    $line = fgets(STDIN);
    if ($line === false) {
        break;
    }
    $text = mb_strtolower(trim($line));

    if ($text == 'пока!') {
        $bye++;
    } else {
        $bye = 0;
    }

    if ($bye == 3) {
        echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
        break;
    }

    if (mb_substr($text, -1) == '!') {
        $year = rand(1930, 1950);
        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
    } else {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}